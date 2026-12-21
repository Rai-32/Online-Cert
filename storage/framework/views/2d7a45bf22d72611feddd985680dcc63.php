<div class="mb-3">
    <label class="form-label">Certification Name</label>
    <input type="text" name="name" class="form-control"
           value="<?php echo e(old('name', $certification->name ?? '')); ?>">
    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="mb-3">
    <label class="form-label">Issuer (e.g. Cisco, Microsoft)</label>
    <input type="text" name="issuer" class="form-control"
           value="<?php echo e(old('issuer', $certification->issuer ?? '')); ?>">
    <?php $__errorArgs = ['issuer'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
        <?php $__currentLoopData = ['Planned', 'In Progress', 'Completed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($s); ?>" <?php echo e(old('status', $certification->status ?? 'Planned') == $s ? 'selected' : ''); ?>>
                <?php echo e($s); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Date Obtained</label>
        <input type="date" name="date_obtained" class="form-control"
               value="<?php echo e(old('date_obtained', isset($certification->date_obtained) ? $certification->date_obtained->format('Y-m-d') : '')); ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Expiry Date</label>
        <input type="date" name="expiry_date" class="form-control"
               value="<?php echo e(old('expiry_date', isset($certification->expiry_date) ? $certification->expiry_date->format('Y-m-d') : '')); ?>">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Notes (optional)</label>
    <textarea name="notes" rows="3" class="form-control"><?php echo e(old('notes', $certification->notes ?? '')); ?></textarea>
</div><?php /**PATH E:\Program Files\cert-monitor\resources\views/certifications/_form.blade.php ENDPATH**/ ?>