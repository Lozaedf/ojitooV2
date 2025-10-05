<?php
<?php if (!empty($NOTIFICATION)): ?>
    <div class="alert alert-<?php echo $NOTIFICATION['type']; ?> alert-dismissible fade show" role="alert">
        <?php if (!empty($NOTIFICATION['title'])): ?>
            <strong>{{notification_title}}</strong><br>
        <?php endif; ?>
        {{notification_message}}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>