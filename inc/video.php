<?php
declare(strict_types=1);
$videoTitle = $videoTitle ?? 'Техника в работе';
$videoCaption = $videoCaption ?? 'Так выглядит реальная работа трактора с мульчером на участке.';
$videoSrc = $videoSrc ?? asset('video/mulcher-work.mp4');
$videoPoster = $videoPoster ?? asset('images/video-poster.jpg');
$videoId = $videoId ?? 'video-full';
$preload = $preload ?? 'metadata';
?>
<div class="video-frame" id="<?= e($videoId) ?>">
    <video
        class="js-video"
        controls
        playsinline
        webkit-playsinline
        preload="<?= e($preload) ?>"
        poster="<?= e($videoPoster) ?>"
        width="848"
        height="480"
        title="<?= e($videoTitle) ?>"
    >
        <source src="<?= e($videoSrc) ?>" type="video/mp4">
        Ваш браузер не воспроизводит видео. <a href="<?= e($videoSrc) ?>">Скачать запись</a>.
    </video>
</div>
<?php if ($videoCaption !== ''): ?>
    <p class="caption"><?= e($videoCaption) ?></p>
<?php endif; ?>
