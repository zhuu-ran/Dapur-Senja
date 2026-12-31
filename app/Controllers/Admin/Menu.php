<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriMenuModel;
use App\Models\MenuModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Menu extends BaseController
{
    public function index(): string
    {
        return view('admin/menu/index', ['menu' => (new MenuModel())->getMenuDenganKategori()]);
    }

    public function tambah(): string
    {
        return $this->form(null);
    }

    public function edit(int $id): string
    {
        return $this->form($this->cari($id));
    }

    // Dipakai untuk tambah ($id kosong) dan update
    public function simpan(?int $id = null)
    {
        $lama = $id !== null ? $this->cari($id) : null;

        $pesan = [
            'required'           => '{field} wajib diisi.',
            'is_not_unique'      => '{field} tidak ditemukan.',
            'min_length'         => '{field} minimal {param} karakter.',
            'max_length'         => '{field} maksimal {param} karakter.',
            'is_natural_no_zero' => '{field} harus angka bulat lebih dari 0.',
            'less_than_equal_to' => '{field} maksimal {param}.',
            'uploaded'           => '{field} gagal diunggah.',
            'is_image'           => '{field} harus berupa gambar.',
            'mime_in'            => '{field} harus JPG, PNG, atau WEBP.',
            'ext_in'             => 'Ekstensi {field} harus jpg, jpeg, png, atau webp.',
            'max_size'           => 'Ukuran {field} maksimal 2 MB.',
        ];
        $kolom = [
            'kategori_id' => ['Kategori', 'required|is_not_unique[kategori_menu.id]'],
            'nama_menu'   => ['Nama menu', 'required|min_length[3]|max_length[150]'],
            'deskripsi'   => ['Deskripsi', 'permit_empty|max_length[500]'],
            'harga'       => ['Harga', 'required|is_natural_no_zero|less_than_equal_to[100000000]'],
        ];

        // Foto boleh kosong; aturan file hanya dipakai jika ada file yang dipilih
        $foto    = $this->request->getFile('foto');
        $adaFoto = $foto !== null && $foto->getError() !== UPLOAD_ERR_NO_FILE;
        if ($adaFoto) {
            $kolom['foto'] = ['Foto', 'uploaded[foto]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]|ext_in[foto,jpg,jpeg,png,webp]|max_size[foto,2048]'];
        }

        $aturan = [];
        foreach ($kolom as $nama => [$label, $rules]) {
            $aturan[$nama] = ['label' => $label, 'rules' => $rules, 'errors' => $pesan];
        }
        if (! $this->validate($aturan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'kategori_id' => $this->request->getPost('kategori_id'),
            'nama_menu'   => trim((string) $this->request->getPost('nama_menu')),
            'deskripsi'   => trim((string) $this->request->getPost('deskripsi')) ?: null,
            'harga'       => $this->request->getPost('harga'),
        ];

        // Simpan foto dengan nama acak agar tidak saling menimpa
        if ($adaFoto) {
            $namaFile = $foto->getRandomName();
            $foto->move(FCPATH . MenuModel::FOLDER_UPLOAD, $namaFile);
            $data['foto'] = $namaFile;
        }

        $model = new MenuModel();
        $id === null ? $model->insert($data) : $model->update($id, $data);

        // Foto lama dibuang setelah data baru tersimpan
        if ($adaFoto && $lama !== null) {
            $this->hapusFoto($lama['foto']);
        }

        return redirect()->to(site_url('admin/menu'))->with('sukses', 'Menu berhasil disimpan.');
    }

    public function hapus(int $id)
    {
        $menu = $this->cari($id);
        (new MenuModel())->delete($id);
        $this->hapusFoto($menu['foto']);

        return redirect()->to(site_url('admin/menu'))->with('sukses', 'Menu berhasil dihapus.');
    }

    private function form(?array $menu): string
    {
        return view('admin/menu/form', [
            'menu'     => $menu,
            'kategori' => (new KategoriMenuModel())->orderBy('id')->findAll(),
        ]);
    }

    private function cari(int $id): array
    {
        $data = (new MenuModel())->find($id);
        if ($data === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $data;
    }

    // Hanya menghapus file di folder upload; gambar bawaan di assets tidak disentuh
    private function hapusFoto(?string $nama): void
    {
        $path = FCPATH . MenuModel::FOLDER_UPLOAD . basename((string) $nama);
        if ($nama && is_file($path)) {
            unlink($path);
        }
    }
}
