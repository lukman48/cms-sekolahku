<?php

namespace App\Controllers\Admin;

use App\Models\ProgramModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Programs extends BaseController
{
    protected $programModel;

    /**
     * Initialize the controller and load the ProgramModel.
     *
     * @param RequestInterface $request
     * @param ResponseInterface $response
     * @param LoggerInterface $logger
     *
     * @return void
     */
    public function initController($request, $response, $logger): void
    {
        parent::initController($request, $response, $logger);
        $this->programModel = new ProgramModel();
    }

    /**
     * Display a listing of the resource.
     *
     * @return string
     */
    public function index(): string
    {
        $this->data['title'] = 'Program Unggulan';
        $this->data['items'] = $this->programModel->orderBy('sort_order', 'ASC')->paginate(10);
        $this->data['pager'] = $this->programModel->pager;

        return view('admin/programs/index', $this->data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return string
     */
    public function new(): string
    {
        $this->data['title'] = 'Tambah Program';
        $this->data['item'] = [];
        return view('admin/programs/form', $this->data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return RedirectResponse
     */
    public function create(): RedirectResponse
    {
        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'icon' => $this->request->getPost('icon'),
            'link_url' => $this->request->getPost('link_url'),
            'link_text' => $this->request->getPost('link_text'),
            'show' => $this->request->getPost('show') ? 1 : 0,
            'sort_order' => (int)($this->request->getPost('sort_order') ?? 0),
        ];

        if ($this->isDangerousUrl($data['link_url'] ?? null)) {
            return redirect()->back()->withInput()->with('error', 'URL tautan tidak valid (skema tidak diizinkan).');
        }

        if (!$this->programModel->insert($data)) {
            $errors = $this->programModel->errors();
            $msg = $errors ? implode(' ', $errors) : 'Gagal menyimpan program.';
            return redirect()->back()->withInput()->with('errors', $errors)->with('error', $msg);
        }

        return redirect()->to('/admin/programs')->with('success', 'Program berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return string|RedirectResponse
     */
    public function edit(int $id): string|RedirectResponse
    {
        $this->data['title'] = 'Edit Program';
        $this->data['item'] = $this->programModel->find($id);

        if (!$this->data['item']) {
            return redirect()->to('/admin/programs')->with('error', 'Program tidak ditemukan.');
        }

        return view('admin/programs/form', $this->data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function update(int $id): RedirectResponse
    {
        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'icon' => $this->request->getPost('icon'),
            'link_url' => $this->request->getPost('link_url'),
            'link_text' => $this->request->getPost('link_text'),
            'show' => $this->request->getPost('show') ? 1 : 0,
            'sort_order' => (int)($this->request->getPost('sort_order') ?? 0),
        ];

        if ($this->isDangerousUrl($data['link_url'] ?? null)) {
            return redirect()->back()->withInput()->with('error', 'URL tautan tidak valid (skema tidak diizinkan).');
        }

        if (!$this->programModel->update($id, $data)) {
            $errors = $this->programModel->errors();
            $msg = $errors ? implode(' ', $errors) : 'Gagal memperbarui program.';
            return redirect()->back()->withInput()->with('errors', $errors)->with('error', $msg);
        }

        return redirect()->to('/admin/programs')->with('success', 'Program berhasil diperbarui.');
    }

    /**
     * Reorder resources via drag-and-drop.
     *
     * @return ResponseInterface
     */
    public function reorder(): ResponseInterface
    {
        $input = json_decode($this->request->getBody(), true);
        if (!is_array($input)) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Payload tidak valid.']);
        }

        $ids = $this->sanitizeReorderIds($input['ids'] ?? null);
        if ($ids === null) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'error' => 'Daftar ID tidak valid.']);
        }

        if (!$this->reorderIdsExist($this->programModel, $ids)) {
            return $this->response->setStatusCode(422)->setJSON(['success' => false, 'error' => 'Sebagian ID tidak ditemukan.']);
        }

        // The admin list is paginated (10 per page). Without an offset, page 2
        // would rewrite sort_order 0..9 and collide with the first page,
        // making the order unstable.
        $offset = max(0, (int)($input['offset'] ?? 0));

        $this->programModel->reorder($ids, $offset);

        return $this->response->setJSON(['success' => true, 'csrfHash' => csrf_hash()]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function delete(int $id): RedirectResponse
    {
        if (!$this->programModel->delete($id)) {
            return redirect()->to('/admin/programs')->with('error', 'Gagal menghapus program.');
        }

        return redirect()->to('/admin/programs')->with('success', 'Program berhasil dihapus.');
    }
}
