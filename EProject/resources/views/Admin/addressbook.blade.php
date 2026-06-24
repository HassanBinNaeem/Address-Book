@extends('Admin.layout')

@section('content')
<link rel="stylesheet" href="../Admin/css/main.css">
<div class="content-main">
    <div class="container-fluid px-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Address Book Management</h2>
            <div class="d-flex">
                <form class="me-3" method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search addresses..." 
                               value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
              
            </div>
        </div>

        <div class="row g-3">
            @forelse($addresses as $address)
            <div class="col-md-6 col-xl-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                             <div class="avatar avatar-sm rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <span>{{ strtoupper(substr($address->name ?? $address->user->name ?? 'U', 0, 1)) }}</span>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $address->name ?? 'N/A' }}</h6>
                                <small class="text-muted">{{ $address->email ?? 'No email' }}</small>
                            </div>
                        </div>

                        <p class="mb-2 text-muted small">
                            <i class="fas fa-map-marker-alt me-1"></i> 
                            {{ $address->address }}, {{ $address->city }}, {{ $address->country }}
                        </p>

                        <p class="mb-2">
                            <i class="fas fa-mobile-alt me-1 text-muted"></i> {{ $address->cellphone }} <br>
                            @if($address->workphone)
                            <i class="fas fa-phone me-1 text-muted"></i> {{ $address->workphone }}
                            @endif
                        </p>

                        <span class="badge bg-{{ $address->category == 'Home' ? 'info' : ($address->category == 'Office' ? 'warning' : 'secondary') }}">
                            {{ $address->category ?? 'Uncategorized' }}
                        </span>

                        <div class="mt-3 d-flex justify-content-between">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addressModal{{ $address->id }}">
                                <i class="fas fa-eye me-1"></i> View
                            </button>
                            <form action="{{ route('address.delete', $address->id) }}" method="POST" onsubmit="return confirm('Delete this address?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash-alt me-1"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="addressModal{{ $address->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Address Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-3 border-bottom pb-2">Contact Info</h6>
                                    <ul class="list-unstyled ps-2">
                                        <li><strong>Name:</strong> {{ $address->name }}</li>
                                        <li><strong>Email:</strong> {{ $address->email ?? 'N/A' }}</li>
                                        <li><strong>Phone:</strong> {{ $address->cellphone }}</li>
                                        @if($address->workphone)
                                        <li><strong>Work Phone:</strong> {{ $address->workphone }}</li>
                                        @endif
                                        <li><strong>DOB:</strong> {{ $address->dateofbirth ?? 'Not specified' }}</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-3 border-bottom pb-2">Address Info</h6>
                                    <ul class="list-unstyled ps-2">
                                        <li><strong>Address:</strong> {{ $address->address }}</li>
                                        <li><strong>City:</strong> {{ $address->city }}</li>
                                        <li><strong>Country:</strong> {{ $address->country }}</li>
                                        <li><strong>Category:</strong> {{ $address->category ?? 'N/A' }}</li>
                                       
                                    </ul>
                                </div>
                            </div>

                            @if($address->remarks)
                            <div class="mt-3">
                                <h6 class="text-muted mb-2">Remarks</h6>
                                <div class="bg-light p-3 rounded">{{ $address->remarks }}</div>
                            </div>
                            @endif
                        </div>
                       
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <h5 class="text-muted">No addresses found</h5>
                @if(request('search') || request('category'))
                <a href="{{ route('admin.address-book.index') }}" class="btn btn-sm btn-outline-primary mt-2">
                    Clear filters
                </a>
                @endif
            </div>
            @endforelse
        </div>

        @if($addresses->hasPages())
        <div class="mt-4">
            {{ $addresses->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
