<?php
$classNames = ['u-comment', 'h-cite'];
$classNames[] = 'comment-type_' . $comment->type();

if ($comment->verified()->isTrue()) {
    $classNames[] = 'verified';
}
?>
<li class="<?= implode(' ', $classNames); ?>" id="c<?= $comment->id(); ?>">
    <?php if ($header = $slots->header()): ?>
        <?= $header ?>
    <?php else: ?>
        <header class="comment-header h-card">
            <div class="comment-header-left">
                Posted by 
                <?php if ($comment->authorUrl()->isNotEmpty()): ?>
                    <a class="u-author" href="<?= $comment->authorUrl(); ?>" rel="nofollow" target="_blank"><?= $comment->authorName(); ?></a>
                <?php else: ?>
                    <span class="p-author"><?= $comment->authorName(); ?></span>
                <?php endif; ?>
                on <a class="u-url" href="<?= $comment->permalink(); ?>"><time class="dt-published"><?php
                    $raw = $comment->createdAt();
                    $formatted = $raw;
                    try {
                        $dt = new DateTime($raw);
                        $formatted = $dt->format('l, F j, Y');
                    } catch (\Throwable $e) {
                        // leave raw
                    }
                    echo htmlspecialchars($formatted, ENT_QUOTES, 'UTF-8');
                ?></time></a>
            </div>
        </header>
    <?php endif; ?>

    <?php if ($body = $slots->body()): ?>
        <?= $body ?>
    <?php else: ?>
        <div class="p-content p-name">
            <div class="comment-avatar"><?= (new mauricerenck\Komments\AvatarHandler())->avatar($comment->authorAvatar()->value(), $comment->authorName()->value()) ?></div>
            <?php // stored text is already escaped, so decode it first to avoid escaping it twice ?>
            <div class="comment-content"><?= esc(html_entity_decode($comment->content()->get('content')->value(), ENT_QUOTES)) ?></div><!-- .comment-content -->
        </div>
    <?php endif; ?>

    <?php if ($replies = $slots->replies()): ?>
        <?= $replies ?>
    <?php endif; ?>
</li>