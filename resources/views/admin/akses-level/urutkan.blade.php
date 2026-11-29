<style>
.akses_level-item,
.subakses_level-item {
    cursor: move;
}

.ui-state-highlight {
    height: 45px;
    background: #f8f9fa;
    border: 2px dashed #0d6efd;
    margin-bottom: 5px;
}

.subakses_level-list {
    margin-left: 25px;
}
.akses_level-item,
.subakses_level-item {
    cursor: move;
    transition: all .15s ease;
}

.akses_level-item:hover,
.subakses_level-item:hover {
    background: #f8f9fa;
}

.akses_level-item:active,
.subakses_level-item:active {
    cursor: grabbing;
}
</style>
<p class="text-end">
    <a href="{{ url('admin/akses-level') }}" class="btn btn-sm btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</p>
<div class="alert alert-info">
    <strong>Urutkan Data</strong>
    <p class="mb-0">Drag dan drop data untuk mengatur urutan tampilan.</p>
</div>

<ul id="akses_level-list" class="list-group">
    @foreach($akses_levels as $akses_level)
    <li class="list-group-item akses_level-item"
        data-id="{{ $akses_level->id_akses_level }}"
        draggable="true">

        <div class="d-flex justify-content-between align-items-center">
            <strong>{{ $akses_level->nama_akses_level }}</strong>
            <span class="badge bg-primary">{{ $akses_level->urutan }}</span>
        </div>

    </li>
    @endforeach
</ul>

<script>
document.addEventListener('DOMContentLoaded', function() {

    initSortable(
        document.getElementById('akses_level-list'),
        function() {

            let order = [];

            document.querySelectorAll('#akses_level-list .akses_level-item')
                .forEach((item, index) => {

                    order.push({
                        id: item.dataset.id,
                        urutan: index + 1
                    });

                });

            simpanUrutan(order);

        }
    );

});

function initSortable(container, onUpdate)
{
    let draggedItem = null;

    container.querySelectorAll('.akses_level-item')
        .forEach(item => {

            item.addEventListener('dragstart', function() {

                draggedItem = this;
                this.classList.add('dragging');

            });

            item.addEventListener('dragend', function() {

                this.classList.remove('dragging');
                onUpdate();

            });

            item.addEventListener('dragover', function(e) {

                e.preventDefault();

                const afterElement =
                    getDragAfterElement(container, e.clientY);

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

function getDragAfterElement(container, y)
{
    const draggableElements =
        [...container.querySelectorAll('.akses_level-item:not(.dragging)')];

    return draggableElements.reduce((closest, child) => {

        const box = child.getBoundingClientRect();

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

    }, {
        offset: Number.NEGATIVE_INFINITY
    }).element;
}

async function simpanUrutan(order)
{
    try {

        const response = await fetch(
            '{{ url("admin/akses-level/update-urutan") }}',
            {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    order: order
                })
            }
        );

        const result = await response.json();

        if (result.status === 'success') {

            await Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: result.message,
                confirmButtonText: 'OK'
            });

            location.reload();

        } else {

            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: result.message ?? 'Gagal memperbarui urutan'
            });

        }

    } catch(error) {

        console.error(error);

        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: 'Tidak dapat terhubung ke server'
        });

    }
}
</script>