<h1>UTM Statistics</h1>

<?php foreach ($tree as $source => $mediums): ?>
    <div><?= h($source) ?></div>

    <?php foreach ($mediums as $medium => $campaigns): ?>
        <div>&nbsp;&nbsp;&nbsp;&nbsp;<?= h($medium) ?></div>

        <?php foreach ($campaigns as $campaign => $contents): ?>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?= h($campaign) ?></div>

            <?php foreach ($contents as $content => $terms): ?>
                <div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?= h($content) ?></div>

                <?php foreach ($terms as $term): ?>
                    <div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?= h($term) ?></div>
                <?php endforeach; ?>

            <?php endforeach; ?>
        <?php endforeach; ?>
    <?php endforeach; ?>
<?php endforeach; ?>

<!-- Пагинация -->
<div style="margin-top: 20px;">
    <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>">← Назад</a>
    <?php endif; ?>

    Страница <?= $page ?> из <?= $totalPages ?>

    <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page + 1 ?>">Вперёд →</a>
    <?php endif; ?>
</div>