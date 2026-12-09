<x-filament-panels::page>
    <div
        x-data="{
            width: window.innerWidth,
            height: window.innerHeight,
            get breakpoint() {
                if (this.width < 640) return 'xs (< 640px · Mobile)';
                if (this.width < 768) return 'sm (640px–767px · Large Phone)';
                if (this.width < 1024) return 'md (768px–1023px · Tablet)';
                if (this.width < 1280) return 'lg (1024px–1279px · Laptop)';
                return 'xl / 2xl (≥ 1280px · Desktop)';
            }
        }"
        x-on:resize.window="width = window.innerWidth; height = window.innerHeight"
        class="space-y-6"
    >
        <x-filament::section>
            <x-slot name="heading">
                Live Viewport Inspector
            </x-slot>
            <x-slot name="description">
                Resize browser atau buka via DevTools / HP asli untuk memantau breakpoint Tailwind aktif.
            </x-slot>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
                    <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Viewport Width</div>
                    <div class="mt-1 text-2xl font-bold text-primary-600 dark:text-primary-400" x-text="width + ' px'"></div>
                </div>
                <div class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
                    <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Viewport Height</div>
                    <div class="mt-1 text-2xl font-bold" x-text="height + ' px'"></div>
                </div>
                <div class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
                    <div class="text-xs font-medium text-gray-500 dark:text-gray-400">Active Breakpoint</div>
                    <div class="mt-1 text-lg font-semibold" x-text="breakpoint"></div>
                </div>
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">
                Checklist Komponen Filament v5 untuk Dites di Mobile
            </x-slot>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
                    <h3 class="font-semibold">1. Responsive Split/Stack Table (Customers)</h3>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Halaman <strong>Customers</strong> memakai <code>Split::make()->from('md')</code> dan <code>Stack</code> sehingga baris berubah menjadi tampilan kartu bertumpuk di layar HP.
                    </p>
                </div>
                <div class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
                    <h3 class="font-semibold">2. Standard Scrollable Table (Products)</h3>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Halaman <strong>Products</strong> memakai tabel multi-kolom standar + toggleable columns + inline <code>ToggleColumn</code> untuk membandingkan horizontal scroll.
                    </p>
                </div>
                <div class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
                    <h3 class="font-semibold">3. Form Tabs, RichEditor & Repeater (Products)</h3>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Buka <strong>Create / Edit Product</strong> untuk mencoba scroll horizontal pada Tabs, toolbar RichEditor, TagsInput, Repeater, dan KeyValue di layar sempit.
                    </p>
                </div>
                <div class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
                    <h3 class="font-semibold">4. List Tabs, Wizard & Slide-Over (Orders)</h3>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Halaman <strong>Orders</strong> punya filter tabs status, 3-step <strong>Wizard</strong> saat Create, RelationManager saat View/Edit, dan aksi <strong>Status Slide-Over</strong>.
                    </p>
                </div>
                <div class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
                    <h3 class="font-semibold">5. Simple Modal Resource (Categories)</h3>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Halaman <strong>Categories</strong> memakai mode simple di mana Create dan Edit berjalan di dalam modal dialog.
                    </p>
                </div>
                <div class="rounded-xl border border-gray-200 p-4 dark:border-white/10">
                    <h3 class="font-semibold">6. Navigation Drawer, Global Search & Bell</h3>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Coba tombol header di atas untuk test Toast, Notification Bell Drawer, Slide-Over, Confirmation Modal, serta menu drawer & Global Search.
                    </p>
                </div>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
