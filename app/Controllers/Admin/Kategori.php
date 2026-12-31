<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriMenuModel;
use App\Models\MenuModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Kategori extends BaseController
{
    private KategoriMenuModel $model;

    public function __construct()
    {
        $this->model = new KategoriMenuModel();
    }

    // Daftar kategori
    public function index(): string
    {
        return view('admin/kategori/index', ['kategori' => $this->model->getDenganJumlahMenu()]);
    }

    // Form tambah (kategori = null)
    public function baru(): string
    {
        return view('admin/kategori/form', ['kategori' => null]);
    }

    // Form edit
    public function edit(int $id): string
    {
        return view('admin/kategori/form', ['kategori' => $this->cari($id)]);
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

    public function hapus(int $id): RedirectResponse
    {
        $this->cari($id);
        $tujuan = redirect()->to(site_url('admin/kategori'));

        // Foreign key: kategori yang masih dipakai menu tidak boleh dihapus
        if ((new MenuModel())->where('kategori_id', $id)->countAllResults() > 0) {
            return $tujuan->with('error', 'Kategori tidak bisa dihapus karena masih memiliki menu.');
        }

        $this->model->delete($id);

        return $tujuan->with('sukses', 'Kategori berhasil dihapus.');
    }

    // Dipakai bersama oleh tambah ($id null) dan edit ($id terisi)
    private function proses(?int $id = null): RedirectResponse
    {
        // is_unique: nama tidak boleh kembar; saat edit, baris miliknya sendiri dikecualikan
        $unik = 'is_unique[kategori_menu.nama_kategori' . ($id ? ",id,{$id}" : '') . ']';

        $valid = $this->validate(
            ['nama_kategori' => "required|min_length[3]|max_length[90]|{$unik}"],
            ['nama_kategori' => [
                'required'   => 'Nama kategori wajib diisi.',
                'min_length' => 'Nama kategori minimal 3 karakter.',
                'max_length' => 'Nama kategori maksimal 90 karakter.',
                'is_unique'  => 'Nama kategori sudah ada.',
            ]]
        );

        if (! $valid) {
            // withInput() agar isian lama tidak hilang
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama = trim((string) $this->request->getPost('nama_kategori'));
        $data = ['nama_kategori' => $nama, 'slug' => $this->buatSlug($nama, $id)];

        $id ? $this->model->update($id, $data) : $this->model->insert($data);

        return redirect()->to(site_url('admin/kategori'))
            ->with('sukses', $id ? 'Kategori berhasil diperbarui.' : 'Kategori berhasil ditambahkan.');
    }

    // Slug otomatis: "Hidangan Laut" -> "hidangan-laut"
    private function buatSlug(string $nama, ?int $id): string
    {
        helper('url');
        $dasar = url_title($nama, '-', true) ?: 'kategori';
        $slug  = $dasar;
        $nomor = 2;

        // Kalau slug sudah dipakai kategori lain, tambahkan angka di belakangnya
        while ($this->model->where('slug', $slug)->where('id !=', $id ?? 0)->countAllResults() > 0) {
            $slug = $dasar . '-' . $nomor++;
        }

        return $slug;
    }

    // Ambil satu kategori, tampilkan 404 jika tidak ada
    private function cari(int $id): array
    {
        return $this->model->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
