{{-- Trigger Button --}}
<button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
    {{ __('app.delete_account') }}
</button>

{{-- Bootstrap Modal --}}
<div class="modal fade" id="confirmDeleteModal" tabindex="-1"
     aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="confirmDeleteModalLabel">
                    {{ __('app.delete_account_confirm_title') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')

                <div class="modal-body">
                    <p class="text-muted">
                        {{ __('app.delete_account_confirm_desc') }}
                    </p>

                    <div class="mt-3">
                        <label for="password" class="form-label">
                            {{ __('app.password') }}
                        </label>
                        <input id="password"
                               name="password"
                               type="password"
                               class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif"
                               placeholder="{{ __('app.password') }}"
                               required />
                        @if($errors->userDeletion->has('password'))
                            <div class="invalid-feedback">
                                {{ $errors->userDeletion->first('password') }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-danger">
                        {{ __('app.delete_account') }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- إعادة فتح الـ modal إذا كان في error --}}
@if($errors->userDeletion->isNotEmpty())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
        modal.show();
    });
</script>
@endif