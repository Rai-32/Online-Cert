

<?php $__env->startSection('content'); ?>


<div class="row mb-4">
    <div class="col-md-3 mb-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">Total</h6>
                <h2><?php echo e($total); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">Completed</h6>
                <h2 class="text-success"><?php echo e($completed); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">In Progress</h6>
                <h2 class="text-primary"><?php echo e($inProgress); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">Expiring in 30 days</h6>
                <h2 class="text-danger"><?php echo e($expiringSoon); ?></h2>
            </div>
        </div>
    </div>
</div>


<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>My Certifications</span>
        <a href="/certifications/create" class="btn btn-primary btn-sm">+ Add</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Issuer</th>
                    <th>Status</th>
                    <th>Obtained</th>
                    <th>Expires</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $certifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($cert->name); ?></td>
                        <td><?php echo e($cert->issuer); ?></td>
                        <td>
                            <?php if($cert->status == 'Completed'): ?>
                                <span class="badge bg-success">Completed</span>
                            <?php elseif($cert->status == 'In Progress'): ?>
                                <span class="badge bg-primary">In Progress</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Planned</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($cert->date_obtained ? $cert->date_obtained->format('M d, Y') : '-'); ?></td>
                        <td>
                            <?php if($cert->expiry_date): ?>
                                <?php echo e($cert->expiry_date->format('M d, Y')); ?>


                                <?php if($cert->expiry_date->isPast()): ?>
                                    <span class="badge bg-danger">Expired</span>
                                <?php elseif($cert->expiry_date->lte(now()->addDays(30))): ?>
                                    <span class="badge bg-warning text-dark">Expiring soon</span>
                                <?php endif; ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="/certifications/<?php echo e($cert->id); ?>/edit" class="btn btn-sm btn-warning">Edit</a>

                            <form action="/certifications/<?php echo e($cert->id); ?>" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this certification?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">No certifications yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\Program Files\cert-monitor\resources\views/certifications/index.blade.php ENDPATH**/ ?>