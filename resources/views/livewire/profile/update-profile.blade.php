<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">
            <i class="bi bi-person-circle text-primary me-2"></i>
            Update Profile Information
        </h5>
    </div>
    <div class="card-body">
        @if(session('profile_updated'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('profile_updated') }}
            </div>
        @endif
        
        <form wire:submit.prevent="updateProfile">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" wire:model="name">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" wire:model="email">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="updateProfile">
                    <i class="bi bi-save me-1"></i> Save Changes
                </span>
                <span wire:loading wire:target="updateProfile">
                    <span class="spinner-border spinner-border-sm me-1"></span>
                    Saving...
                </span>
            </button>
        </form>
    </div>
</div>