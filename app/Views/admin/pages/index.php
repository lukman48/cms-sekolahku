<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Halaman Statis</h4>
        <p class="text-body-tertiary small mb-0">Kelola halaman statis seperti visi misi, sejarah, dll.</p>
    </div>
    <a href="/admin/pages/new" class="btn btn-primary rounded-pill px-3">
        <i class="ti ti-plus me-1"></i>Tambah Halaman
    </a>
</div>

<div class="card shadow-sm border-0 rounded-3">
    <div class="table-responsive">
        <table class="table table-crud table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:60px">#</th>
                    <th>Judul</th>
                    <th style="width:120px">Slug</th>
                    <th style="width:90px">Status</th>
                    <th style="width:80px">Menu</th>
                    <th style="width:130px">Dibuat</th>
                    <th style="width:110px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $i => $item): ?>
                <tr>
                    <td><span class="badge bg-body-tertiary text-body-tertiary fw-normal"><?= $i + 1 + (($pager->getCurrentPage() - 1) * 10) ?></span></td>
                    <td class="fw-medium"><?= esc($item['title']) ?></td>
                    <td><code>/<?= esc($item['slug']) ?></code></td>
                    <td>
                        <?php if ($item['status'] === 'published'): ?>
                            <span class="badge bg-success">Published</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Draft</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (in_array((int) $item['id'], $menu_page_ids ?? [], true)): ?>
                            <span class="badge bg-info text-dark"><i class="ti ti-menu-2 me-1"></i>Menu</span>
                        <?php else: ?>
                            <span class="text-body-tertiary small">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-body-secondary small"><?= $item['created_at'] ? date('d M Y H:i', strtotime($item['created_at'])) : '-' ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="/admin/pages/edit/<?= $item['id'] ?>" class="btn btn-sm btn-outline-warning border-0" title="Edit">
                                <i class="ti ti-edit"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger border-0" title="Hapus" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $item['id'] ?>">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>
                        <div class="modal fade" id="deleteModal<?= $item['id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-sm modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header border-0 pb-0">
                                        <h6 class="modal-title">Konfirmasi Hapus</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        Yakin ingin menghapus "<strong><?= esc($item['title']) ?></strong>"?
                                    </div>
                                    <div class="modal-footer border-0 pt-0">
                                        <button class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <form action="/admin/pages/delete/<?= $item['id'] ?>" method="post" class="d-inline"><?= csrf_field() ?><button type="submit" class="btn btn-sm btn-danger">Hapus</button></form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($items)): ?>
                <tr><td colspan="7" class="text-center py-5 text-body-tertiary">Tidak ada halaman ditemukan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pager->links()): ?>
    <div class="d-flex justify-content-center py-3 border-top">
        <?= $pager->links() ?>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
