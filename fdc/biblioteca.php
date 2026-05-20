<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';
require_login();
$materia_actual = basename(__DIR__);

$stmt = mysqli_prepare($conn, "SELECT * FROM biblioteca WHERE materia = ? ORDER BY categoria DESC, titulo ASC");
mysqli_stmt_bind_param($stmt, 's', $materia_actual);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$videos = [];
$documentos = [];
$videoExt = ['mp4', 'webm', 'ogg'];
$docExt = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'txt'];

if ($res) {
    while ($d = mysqli_fetch_assoc($res)) {
        $archivo = (string)($d['archivo'] ?? '');
        $embed = youtube_embed_url($archivo);
        $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
        if ($embed !== '' || in_array($ext, $videoExt, true)) {
            $d['_embed'] = $embed;
            $d['_safe_video_src'] = $embed !== '' ? $embed : safe_public_file_url('../uploads', $archivo, $videoExt);
            if ($d['_safe_video_src'] !== '') { $videos[] = $d; }
        } else {
            $d['_safe_doc_src'] = safe_public_file_url('../uploads', $archivo, $docExt);
            if ($d['_safe_doc_src'] !== '') { $documentos[] = $d; }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="manifest" href="site.webmanifest">
    <meta name="theme-color" content="#020617">
    <meta charset="UTF-8">
    <title>Biblioteca // <?php echo e(strtoupper($materia_actual)); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #020617; --glass: rgba(15, 23, 42, 0.6); --border: rgba(255,255,255,0.05); --accent: #38bdf8; }
        body { background: var(--bg); color: #f8fafc; font-family: sans-serif; background-image: radial-gradient(at 50% 0%, #1e293b 0%, #020617 80%); min-height: 100vh; padding: 30px; }
        .box-glass { background: var(--glass); border: 1px solid var(--border); border-radius: 24px; padding: 25px; backdrop-filter: blur(12px); transition: 0.3s; height: 100%; display: flex; flex-direction: column; position: relative; }
        .box-glass:hover { transform: translateY(-5px); border-color: var(--accent); }
        .section-title { border-left: 4px solid var(--accent); padding-left: 15px; margin: 40px 0 20px; text-transform: uppercase; letter-spacing: 1px; }
        .btn-play { background: var(--accent); color: #020617; font-weight: 800; border-radius: 12px; width: 100%; border: none; padding: 12px; }
        .badge-cat { position: absolute; top: 15px; right: 15px; background: rgba(255,255,255,0.08); color: var(--accent); padding: 4px 10px; border-radius: 8px; font-size: .7rem; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container pb-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <a href="index.php" class="btn btn-outline-light rounded-pill px-4 fw-bold">DASHBOARD</a>
            <div class="text-end">
                <h2 class="fw-bold mb-0">Repositorio: <?php echo e(strtoupper($materia_actual)); ?></h2>
                <small class="opacity-50">Repositorio protegido</small>
            </div>
        </div>

        <?php if (!empty($videos)): ?>
            <h5 class="section-title fw-bold">Videoteca</h5>
            <div class="row g-4">
                <?php foreach ($videos as $v): ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="box-glass">
                            <span class="badge-cat">VIDEO</span>
                            <i class="fas <?php echo ($v['_embed'] !== '') ? 'fa-brands fa-youtube text-danger' : 'fa-play-circle'; ?> display-6 mb-3 mt-2" style="color: var(--accent);"></i>
                            <h6 class="fw-bold"><?php echo e($v['titulo'] ?? 'Sin título'); ?></h6>
                            <p class="small text-secondary mb-4"><?php echo e($v['descripcion'] ?? ''); ?></p>
                            <div class="mt-auto">
                                <button type="button" class="btn btn-play shadow-lg js-video-open"
                                    data-src="<?php echo e($v['_safe_video_src']); ?>"
                                    data-kind="<?php echo $v['_embed'] !== '' ? 'youtube' : 'local'; ?>"
                                    data-title="<?php echo e($v['titulo'] ?? 'Video'); ?>">REPRODUCIR</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <h5 class="section-title text-white fw-bold">Documentación y dossiers</h5>
        <div class="row g-4">
            <?php if (!empty($documentos)): foreach ($documentos as $doc): ?>
                <div class="col-md-4 col-lg-3">
                    <div class="box-glass">
                        <span class="badge-cat"><?php echo e($doc['categoria'] ?? 'DOC'); ?></span>
                        <i class="fas fa-file-pdf text-danger display-6 mb-3 mt-2"></i>
                        <h6 class="fw-bold"><?php echo e($doc['titulo'] ?? 'Sin título'); ?></h6>
                        <p class="small text-secondary mb-4"><?php echo e($doc['descripcion'] ?? ''); ?></p>
                        <div class="mt-auto">
                            <a href="<?php echo e($doc['_safe_doc_src']); ?>" class="btn btn-outline-light w-100 btn-sm rounded-3 fw-bold py-2" download rel="noopener">
                                <i class="fas fa-download me-2"></i>DESCARGAR
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; else: ?>
                <p class="opacity-50 ps-3">No hay documentos cargados.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="modal fade" id="modalVideo" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content bg-black border-0">
                <div class="modal-header border-0">
                    <h6 class="modal-title fw-bold" id="vT" style="color: var(--accent);"></h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0 text-center" id="videoContainer"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const modalVideo = document.getElementById('modalVideo');
        const container = document.getElementById('videoContainer');
        const title = document.getElementById('vT');

        document.querySelectorAll('.js-video-open').forEach((btn) => {
            btn.addEventListener('click', () => {
                container.textContent = '';
                title.textContent = btn.dataset.title || 'Video';
                const src = btn.dataset.src || '';
                if (!src) return;

                if (btn.dataset.kind === 'youtube') {
                    const iframe = document.createElement('iframe');
                    iframe.width = '100%';
                    iframe.height = '450';
                    iframe.src = src + '?autoplay=1';
                    iframe.setAttribute('frameborder', '0');
                    iframe.setAttribute('allow', 'autoplay; encrypted-media');
                    iframe.setAttribute('allowfullscreen', 'allowfullscreen');
                    container.appendChild(iframe);
                } else {
                    const video = document.createElement('video');
                    video.controls = true;
                    video.autoplay = true;
                    video.className = 'w-100';
                    video.style.maxHeight = '80vh';
                    const source = document.createElement('source');
                    source.src = src;
                    source.type = src.toLowerCase().endsWith('.webm') ? 'video/webm' : 'video/mp4';
                    video.appendChild(source);
                    container.appendChild(video);
                }
                new bootstrap.Modal(modalVideo).show();
            });
        });

        modalVideo.addEventListener('hidden.bs.modal', () => { container.textContent = ''; });
    </script>
</body>
</html>
