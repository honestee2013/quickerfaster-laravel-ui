<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">
            <i class="bi bi-shield-lock text-warning me-2"></i>
            Update Password
        </h5>
    </div>
    <div class="card-body">
        @if(session('password_updated'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('password_updated') }}
            </div>
        @endif
        
        <form wire:submit.prevent="updatePassword">
            <div class="mb-3">
                <label for="current_password" class="form-label">Current Password</label>
                <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                       id="current_password" wire:model="current_password">
                @error('current_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">New Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                       id="password" wire:model="password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirm New Password</label>
                <input type="password" class="form-control" 
                       id="password_confirmation" wire:model="password_confirmation">
            </div>
            
            <button type="submit" class="btn btn-warning" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="updatePassword">
                    <i class="bi bi-key me-1"></i> Update Password
                </span>
                <span wire:loading wire:target="updatePassword">
                    <span class="spinner-border spinner-border-sm me-1"></span>
                    Updating...
                </span>
            </button>
        </form>
    </div>
</div>