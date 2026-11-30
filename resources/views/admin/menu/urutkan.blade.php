<style>
.menu-item,
.submenu-item {
    cursor: move;
}

.ui-state-highlight {
    height: 45px;
    background: #f8f9fa;
    border: 2px dashed #0d6efd;
    margin-bottom: 5px;
}

.submenu-list {
    margin-left: 25px;
}
.menu-item,
.submenu-item {
    cursor: move;
    transition: all .15s ease;
}

.menu-item:hover,
.submenu-item:hover {
    background: #f8f9fa;
}

.menu-item:active,
.submenu-item:active {
    cursor: grabbing;
}
</style>
<p class="text-end">
    <a href="{{ url('admin/menu') }}" class="btn btn-sm btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</p>
<div class="alert alert-info">
    <strong>Urutkan Menu dan Submenu</strong>
    <p class="mb-0">Drag dan drop menu untuk mengatur urutan tampilan.</p>
</div>

<ul id="menu-list" class="list-group">

    @foreach($menus as $menu)

    <li class="list-group-item menu-item" data-id="{{ $menu->id_menu }}" draggable="true">

        <div class="d-flex justify-content-between">
            <strong>{{ $menu->nama_menu }}</strong>
            <span class="badge bg-primary">{{ $menu->urutan }}</span>
        </div>

        @if($menu->children->count() > 0)

        <ul class="list-group mt-2 submenu-list"
            data-parent="{{ $menu->id_menu }}">

            @foreach($menu->children as $submenu)

            <li class="list-group-item submenu-item"
                data-id="{{ $submenu->id_menu }}" draggable="true">

                <div class="d-flex justify-content-between">
                    <span>
                        &nbsp;&nbsp;&nbsp;└─ {{ $submenu->nama_menu }}
                    </span>

                    <span class="badge bg-secondary">
                        {{ $submenu->urutan }}
                    </span>
                </div>

            </li>

            @endforeach

        </ul>

        @endif

    </li>

    @endforeach

</ul>

<script>
document.addEventListener('DOMContentLoaded', function() {

    initSortable(
        document.getElementById('menu-list'),
        '.menu-item',
        function() {

            let order = [];

            document.querySelectorAll('#menu-list > .menu-item')
                .forEach((item, index) => {

                    order.push({
                        id: item.dataset.id,
                        urutan: index + 1
                    });

                });

            simpanUrutan('menu', null, order);
        }
    );

    document.querySelectorAll('.submenu-list')
        .forEach(submenu => {

            initSortable(
                submenu,
                '.submenu-item',
                function() {

                    let order = [];

                    submenu.querySelectorAll(':scope > .submenu-item')
                        .forEach((item, index) => {

                            order.push({
                                id: item.dataset.id,
                                urutan: index + 1
                            });

                        });

                    simpanUrutan(
                        'submenu',
                        submenu.dataset.parent,
                        order
                    );

                }
            );

        });

});


function initSortable(container, itemSelector, onUpdate)
{
    let draggedItem = null;

    container.querySelectorAll(itemSelector)
        .forEach(item => {

            item.addEventListener('dragstart', function() {

                draggedItem = this;

                setTimeout(() => {
                    this.style.opacity = '0.5';
                }, 0);

            });

            item.addEventListener('dragend', function() {

                this.style.opacity = '1';

                onUpdate();

            });

            item.addEventListener('dragover', function(e) {

                e.preventDefault();

                const afterElement =
                    getDragAfterElement(
                        container,
                        e.clientY,
                        itemSelector
                    );

                if (afterElement == null) {

                    container.appendChild(draggedItem);

                } else {

                    container.insertBefore(
                        draggedItem,
                        afterElement
                    );

                }

            });

        });
}


function getDragAfterElement(
    container,
    y,
    itemSelector
) {

    const draggableElements =
        [...container.querySelectorAll(itemSelector)]
        .filter(el => !el.classList.contains('dragging'));

    return draggableElements.reduce(
        (closest, child) => {

            const box =
                child.getBoundingClientRect();

            const offset =
                y - box.top - box.height / 2;

            if (
                offset < 0 &&
                offset > closest.offset
            ) {

                return {
                    offset: offset,
                    element: child
                };

            }

            return closest;

        },
        {
            offset: Number.NEGATIVE_INFINITY
        }
    ).element;

}


async function simpanUrutan(
    tipe,
    parentId,
    order
)
{
    try {

        const response = await fetch(
            '{{ url("admin/menu/update-urutan") }}',
            {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },

                body: JSON.stringify({
                    tipe: tipe,
                    parent_id: parentId,
                    order: order
                })
            }
        );

        const result = await response.json();

        if(result.status === 'success') {

            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: result.message ??
                      'Urutan berhasil diperbarui',
                timer: 1500,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });

        } else {

            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: result.message ??
                      'Gagal memperbarui urutan'
            });

        }

    } catch(error) {

        console.error(error);

        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: 'Tidak dapat terhubung ke server.'
        });

    }
}
</script>