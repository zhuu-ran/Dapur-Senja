<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriMenuModel;
use App\Models\MenuModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Kategori extends BaseController
{
    public function index(): string
    {
        // LEFT JOIN agar kategori tanpa menu tetap tampil (jumlah 0)
        $kategori = (new KategoriMenuModel())
            ->select('kategori_menu.*, COUNT(menu.id) AS jumlah_menu')
            ->join('menu', 'menu.kategori_id = kategori_menu.id', 'left')
            ->groupBy('kategori_menu.id')
            ->orderBy('kategori_menu.id')
            ->findAll();

        return view('admin/kategori/index', ['kategori' => $kategori]);
    }

    public function tambah(): string
    {
        return view('admin/kategori/form', ['kategori' => null]);
    }

    public function edit(int $id): string
    {
        return view('admin/kategori/form', ['kategori' => $this->cari($id)]);
    }

    // Dipakai untuk tambah ($id kosong) dan update
    public function simpan(?int $id = null)
    {
        if ($id !== null) {
            $this->cari($id);
        }

        $valid = $this->validate(['nama_kategori' => [
            'label'  => 'Nama kategori',
            'rules'  => 'required|min_length[3]|max_length[100]',
            'errors' => [
                'required'   => '{field} wajib diisi.',
                'min_length' => '{field} minimal {param} karakter.',
                'max_length' => '{field} maksimal {param} karakter.',
            ],
        ]]);
        if (! $valid) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        helper('url');
        $nama  = trim((string) $this->request->getPost('nama_kategori'));
        $slug  = url_title($nama, '-', true); // slug otomatis dari nama
        $model = new KategoriMenuModel();

        // Slug harus unik, kecuali milik data yang sedang diedit
        $sama = $model->where('slug', $slug)->first();
        if ($slug === '' || ($sama && (int) $sama['id'] !== $id)) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori tidak valid atau sudah dipakai.');
        }

        $data = ['nama_kategori' => $nama, 'slug' => $slug];
        $id === null ? $model->insert($data) : $model->update($id, $data);

        return redirect()->to(site_url('admin/kategori'))->with('sukses', 'Kategori berhasil disimpan.');
    }

    public function hapus(int $id)
    {
        $this->cari($id);
        $tujuan = redirect()->to(site_url('admin/kategori'));

        // Foreign key melarang hapus kategori yang masih punya menu
        if ((new MenuModel())->where('kategori_id', $id)->countAllResults() > 0) {
            return $tujuan->with('error', 'Kategori masih memiliki menu, tidak bisa dihapus.');
        }

        (new KategoriMenuModel())->delete($id);

        return $tujuan->with('sukses', 'Kategori berhasil dihapus.');
    }

    private function cari(int $id): array
    {
        $data = (new KategoriMenuModel())->find($id);
        if ($data === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $data;
    }
}
