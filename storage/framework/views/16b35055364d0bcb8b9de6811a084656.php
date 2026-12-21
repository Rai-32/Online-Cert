

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">Add Certification</div>
    <div class="card-body">
        <form action="/certifications" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo $__env->make('certifications._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="/certifications" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\Program Files\cert-monitor\resources\views/certifications/create.blade.php ENDPATH**/ ?>