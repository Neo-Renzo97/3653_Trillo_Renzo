
<?php $__env->startSection('title', 'Inventario de Productos — TechStore S.A.C.'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Gestión de Productos — TechStore S.A.C.</h3>
    <a href="<?php echo e(route('productos.create')); ?>" class="btn btn-primary">+ Nuevo Producto</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($producto->id); ?></td>
                            <td><code><?php echo e($producto->codigo); ?></code></td>
                            <td><?php echo e($producto->nombre); ?></td>
                            <td><?php echo e($producto->categoria); ?></td>
                            <td>S/ <?php echo e(number_format($producto->precio, 2)); ?></td>
                            <td><?php echo e($producto->stock); ?></td>
                            <td>
                                <?php if($producto->estado === 'Disponible'): ?>
                                    <span class="badge bg-success"><?php echo e($producto->estado); ?></span>
                                <?php elseif($producto->estado === 'Agotado'): ?>
                                    <span class="badge bg-warning text-dark"><?php echo e($producto->estado); ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?php echo e($producto->estado); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="<?php echo e(route('productos.edit', $producto)); ?>" class="btn btn-sm btn-warning">Editar</a>
                                <form action="<?php echo e(route('productos.destroy', $producto)); ?>" method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('¿Seguro que deseas eliminar el producto <?php echo e($producto->nombre); ?>?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No hay productos registrados todavía.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Neogame\Desktop\techstore\resources\views/productos/index.blade.php ENDPATH**/ ?>