<?php $__env->startSection('title', 'Projects'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Projects</h1>
        <a href="<?php echo e(route('admin.projects.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Project
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th>Order</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <?php if($project->image): ?>
                                        <img src="<?php echo e(asset('storage/' . $project->image)); ?>" alt="<?php echo e($project->title); ?>" style="width: 50px; height: 50px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-secondary" style="width: 50px; height: 50px;"></div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($project->title); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($project->status === 'published' ? 'success' : 'warning'); ?>">
                                        <?php echo e(ucfirst($project->status)); ?>

                                    </span>
                                </td>
                                <td>
                                    <?php if($project->featured): ?>
                                        <i class="bi bi-star-fill text-warning"></i>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($project->order); ?></td>
                                <td><?php echo e($project->created_at->format('M d, Y')); ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="<?php echo e(route('admin.projects.edit', $project)); ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="<?php echo e(route('admin.projects.destroy', $project)); ?>" method="POST" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">No projects found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php echo e($projects->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/Portfolio/resources/views/admin/projects/index.blade.php ENDPATH**/ ?>