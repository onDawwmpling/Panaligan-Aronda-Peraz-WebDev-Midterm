@props(['id' => 'deleteModal'])

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow border-0">
            <div class="modal-header border-0 pb-1">
                <h5 class="modal-title fw-bold delete-modal-title">Delete item?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-1">
                <p class="text-muted mb-0 delete-modal-message"></p>
            </div>
            <div class="modal-footer border-0 pt-2">
                <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="#" class="delete-modal-form d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-3 delete-modal-confirm">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById(@json($id));
        if (!modal) return;

        modal.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            modal.querySelector('.delete-modal-title').textContent = trigger.getAttribute('data-title') || 'Delete item?';
            modal.querySelector('.delete-modal-message').textContent = trigger.getAttribute('data-message') || '';
            modal.querySelector('.delete-modal-form').setAttribute('action', trigger.getAttribute('data-action') || '#');
            modal.querySelector('.delete-modal-confirm').textContent = trigger.getAttribute('data-confirm') || 'Delete';
        });
    });
</script>
