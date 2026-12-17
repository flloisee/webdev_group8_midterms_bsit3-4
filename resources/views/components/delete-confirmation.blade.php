
<div class="modal fade" id="deleteConfirmationModal" tabindex="-1"
    aria-labelledby="deleteConfirmationTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="deleteConfirmationForm" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="deleteConfirmationTitle">
                        Delete item?
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body" id="deleteConfirmationMessage">
                    Are you sure you want to delete this item?
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"
                        id="deleteConfirmationButton">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('deleteConfirmationModal');
        const form = document.getElementById('deleteConfirmationForm');
        const title = document.getElementById('deleteConfirmationTitle');
        const message = document.getElementById('deleteConfirmationMessage');
        const button = document.getElementById('deleteConfirmationButton');

        modal.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;

            form.action = trigger.dataset.action;
            title.textContent = trigger.dataset.title;
            message.textContent = trigger.dataset.message;
            button.textContent = trigger.dataset.button;
        });
    });
</script>
