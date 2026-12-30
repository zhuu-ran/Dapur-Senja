<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ReservasiModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Reservasi extends BaseController
{
    // Harus sama dengan ENUM di database
    private const STATUS = ['Menunggu', 'Dikonfirmasi', 'Selesai', 'Batal'];

    public function index(): string
    {
        $filter = $this->request->getGet('status');
        $model  = new ReservasiModel();

        // Filter hanya dipakai jika nilainya dikenal; selain itu tampil semua
        if (in_array($filter, self::STATUS, true)) {
            $model->where('status', $filter);
        } else {
            $filter = null;
        }

        return view('admin/reservasi/index', [
            'reservasi'  => $model->orderBy('tanggal', 'DESC')->orderBy('jam', 'DESC')->findAll(),
            'filter'     => $filter,
            'daftar'     => self::STATUS,
        ]);
    }

    public function tambah(): string
    {
        return view('admin/reservasi/form', ['r' => null, 'daftar' => self::STATUS]);
    }

    public function edit(int $id): string
    {
        return view('admin/reservasi/form', ['r' => $this->cari($id), 'daftar' => self::STATUS]);
    }

    public function simpan(?int $id = null)
    {
        if ($id !== null) {
            $this->cari($id);
        }

        // [label, aturan]
        $kolom = [
            'nama'        => ['Nama', 'required|max_length[100]'],
            'email'       => ['Email', 'required|valid_email|max_length[150]'],
            'no_hp'       => ['No. HP', 'required|min_length[8]|max_length[20]'],
            'tanggal'     => ['Tanggal', 'required|valid_date[Y-m-d]'],
            'jam'         => ['Jam', 'required|valid_date[H:i]'],
            'jumlah_tamu' => ['Jumlah tamu', 'required|is_natural_no_zero|less_than_equal_to[100]'],
            'catatan'     => ['Catatan', 'permit_empty|max_length[500]'],
            'status'      => ['Status', 'required|in_list[' . implode(',', self::STATUS) . ']'],
        ];
        $pesan = [
            'required'           => '{field} wajib diisi.',
            'valid_email'        => 'Format email tidak valid.',
            'valid_date'         => 'Format {field} tidak valid.',
            'min_length'         => '{field} minimal {param} karakter.',
            'max_length'         => '{field} maksimal {param} karakter.',
            'is_natural_no_zero' => '{field} harus angka lebih dari 0.',
            'less_than_equal_to' => '{field} maksimal {param}.',
            'in_list'            => '{field} tidak dikenal.',
        ];
        $aturan = [];
        foreach ($kolom as $nama => [$label, $rules]) {
            $aturan[$nama] = ['label' => $label, 'rules' => $rules, 'errors' => $pesan];
        }

        if (! $this->validate($aturan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Hanya kolom yang lolos validasi yang disimpan
        $data = array_intersect_key($this->validator->getValidated(), $kolom);
        $data['catatan'] = ($data['catatan'] ?? '') ?: null;

        $model = new ReservasiModel();
        $id === null ? $model->insert($data) : $model->update($id, $data);

        return redirect()->to(site_url('admin/reservasi'))->with('sukses', 'Reservasi berhasil disimpan.');
    }

    public function status(int $id)
    {
        $this->cari($id);
        $status = $this->request->getPost('status');

        if (! in_array($status, self::STATUS, true)) {
            return redirect()->back()->with('error', 'Status tidak dikenal.');
        }

        (new ReservasiModel())->update($id, ['status' => $status]);

        return redirect()->back()->with('sukses', 'Status reservasi diperbarui.');
    }

    public function hapus(int $id)
    {
        $this->cari($id);
        (new ReservasiModel())->delete($id);

        return redirect()->back()->with('sukses', 'Reservasi berhasil dihapus.');
    }

    private function cari(int $id): array
    {
        $data = (new ReservasiModel())->find($id);
        if ($data === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $data;
    }
}
