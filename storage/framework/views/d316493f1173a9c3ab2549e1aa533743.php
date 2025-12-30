<?php $__env->startSection('content'); ?>
<div class="space-y-12">

    <!-- Carrusel -->
    <div x-data="{ activeSlide: 0, slides: ['banner1.png', 'banner2.png', 'banner3.png'] }"
         x-init="setInterval(() => { activeSlide = (activeSlide + 1) % slides.length }, 5000)"
         class="relative w-full h-64 sm:h-96 overflow-hidden rounded-lg shadow">

        <!-- Slides -->
        <template x-for="(slide, index) in slides" :key="index">
            <div x-show="activeSlide === index"
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 transform scale-105"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-700"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95"
                 class="absolute inset-0">
                <img :src="'/images/' + slide" alt="Banner"
                     class="w-full h-full object-cover">
            </div>
        </template>

        <!-- Botones izquierda/derecha -->
        <button @click="activeSlide = (activeSlide - 1 + slides.length) % slides.length"
                class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-black/50 text-white px-3 py-1 rounded-full">
            ‹
        </button>
        <button @click="activeSlide = (activeSlide + 1) % slides.length"
                class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-black/50 text-white px-3 py-1 rounded-full">
            ›
        </button>

        <!-- Indicadores -->
        <div class="absolute bottom-4 w-full flex justify-center space-x-2">
            <template x-for="(slide, index) in slides" :key="index">
                <div @click="activeSlide = index"
                     class="w-3 h-3 rounded-full cursor-pointer"
                     :class="activeSlide === index ? 'bg-red-600' : 'bg-gray-300'">
                </div>
            </template>
        </div>
    </div>

    <!-- Sección de productos destacados -->
    <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-6">🥩 Productos destacados</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                    <div class="h-40 bg-gray-100 flex items-center justify-center">
                        <span class="text-5xl">🥩</span>
                    </div>
                    <div class="p-4 space-y-2">
                        <h3 class="text-lg font-bold text-gray-800"><?php echo e($product->nombre); ?></h3>
                        <p class="text-sm text-gray-600"><?php echo e($product->descripcion); ?></p>
                        <p class="text-red-600 font-bold text-lg">$<?php echo e(number_format($product->precio, 0)); ?></p>
                        <a href="<?php echo e(route('orders.create')); ?>"
                           class="inline-block mt-2 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            Comprar
                        </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USUARIO\Desktop\carnecal-task-createOrder\resources\views/home.blade.php ENDPATH**/ ?>