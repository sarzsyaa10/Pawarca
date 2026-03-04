<?php $pager->setSurroundCount(2); ?>

<nav class="pagination-container">
    <ul class="pagination">
        <?php if ($pager->hasPreviousPage()): ?>
            <li><a href="<?= $pager->getFirst() ?>">&laquo; First</a></li>
            <li><a href="<?= $pager->getPreviousPage() ?>">&lt; Prev</a></li>
        <?php endif; ?>

        <?php foreach ($pager->links() as $link): ?>
            <li class="<?= $link['active'] ? 'active' : '' ?>">
                <a href="<?= $link['uri'] ?>">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach; ?>

        <?php if ($pager->hasNextPage()): ?>
            <li><a href="<?= $pager->getNextPage() ?>">Next &gt;</a></li>
            <li><a href="<?= $pager->getLast() ?>">Last &raquo;</a></li>
        <?php endif; ?>
    </ul>
</nav>
