<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ReservasiModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Reservasi extends BaseController
{
    private ReservasiModel $model;

    public function __construct()
    {
        $this->model = new ReservasiModel();
    }

    // Daftar reservasi + filter status dari URL (?status=Menunggu)
    public function index(): string
    {
        $filter = (string) $this->request->getGet('status'); // getGet() = $_GET

        // Hanya status yang dikenal yang dipakai menyaring; selain itu tampil semua
        if (isset(ReservasiModel::STATUS[$filter])) {
            $this->model->where('status', $filter);
        } else {
            $filter = '';
        }

        return view('admin/reservasi/index', [
            'reservasi' => $this->model->orderBy('tanggal', 'DESC')->orderBy('jam', 'DESC')->findAll(),
            'filter'    => $filter,
            'badge'     => ReservasiModel::STATUS,
        ]);
    }

    public function baru(): string
    {
        return view('admin/reservasi/form', ['reservasi' => null, 'badge' => ReservasiModel::STATUS]);
    }

    public function edit(int $id): string
    {
        return view('admin/reservasi/form', ['reservasi' => $this->cari($id), 'badge' => ReservasiModel::STATUS]);
    }

    public function simpan(): RedirectResponse
    {
        return $this->proses();
    }

    public function update(int $id): RedirectResponse
    {
        $this->cari($id);

        return $this->proses($id);
    }

    // Ubah status cepat langsung dari tabel
    public function status(int $id): RedirectResponse
    {
        $this->cari($id);

        $status = (string) $this->request->getPost('status');
        $filter = (string) $this->request->getPost('filter');

        // Kembali ke tab filter yang sedang dibuka
        $url    = site_url('admin/reservasi') . (isset(ReservasiModel::STATUS[$filter]) ? '?status=' . $filter : '');
        $tujuan = redirect()->to($url);

        if (! isset(ReservasiModel::STATUS[$status])) {
            return $tujuan->with('error', 'Status tidak dikenal.');
        }

        $this->model->update($id, ['status' => $status]);

        return $tujuan->with('sukses', 'Status reservasi diubah menjadi ' . $status . '.');
    }

    public function hapus(int $id): RedirectResponse
    {
        $this->cari($id);
        $this->model->delete($id);

        return redirect()->to(site_url('admin/reservasi'))->with('sukses', 'Reservasi berhasil dihapus.');
    }

    // Dipakai bersama oleh tambah ($id null) dan edit ($id terisi)
    private function proses(?int $id = null): RedirectResponse
    {
        // Aturan validasi bawaan CI4: [label, aturan]
        $aturan = [
            'nama'        => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'email'       => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[150]'],
            'no_hp'       => ['label' => 'Nomor HP', 'rules' => ['required', 'regex_match[/^[0-9+\- ]{8,20}$/]']],
            'tanggal'     => ['label' => 'Tanggal', 'rules' => 'required|valid_date[Y-m-d]'],
            'jam'         => ['label' => 'Jam', 'rules' => 'required|valid_date[H:i]'],
            'jumlah_tamu' => ['label' => 'Jumlah tamu', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[100]'],
            'catatan'     => ['label' => 'Catatan', 'rules' => 'permit_empty|max_length[500]'],
            'status'      => ['label' => 'Status', 'rules' => 'required|in_list[' . implode(',', array_keys(ReservasiModel::STATUS)) . ']'],
        ];

        // Pesan error berbahasa Indonesia; {field} diganti label di atas
        $pesan = [
            'required'           => '{field} wajib diisi.',
            'max_length'         => '{field} maksimal {param} karakter.',
            'valid_email'        => 'Format email tidak valid.',
            'regex_match'        => '{field} harus 8-20 karakter berupa angka.',
            'valid_date'         => '{field} tidak valid.',
            'is_natural_no_zero' => '{field} harus angka lebih dari 0.',
            'less_than_equal_to' => '{field} maksimal {param} orang.',
            'in_list'            => '{field} tidak dikenal.',
        ];
        foreach (array_keys($aturan) as $kolom) {
            $aturan[$kolom]['errors'] = $pesan;
        }

        if (! $this->validate($aturan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Ambil hanya kolom yang ada di aturan
        $data = $this->request->getPost(array_keys($aturan));
        $data['catatan'] = trim((string) $data['catatan']) ?: null; // kosong disimpan NULL

        $id ? $this->model->update($id, $data) : $this->model->insert($data);

        return redirect()->to(site_url('admin/reservasi'))
            ->with('sukses', $id ? 'Reservasi berhasil diperbarui.' : 'Reservasi berhasil ditambahkan.');
    }

    private function cari(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
