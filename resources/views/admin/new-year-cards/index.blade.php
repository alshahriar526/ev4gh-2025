@extends('admin.layout.admin-master')

@section('styles')
    <style>
        .nyc-thumb {
            width: 72px;
            height: 90px;
            object-fit: cover;
            border-radius: 6px;
        }

        .nyc-greeting {
            max-width: 360px;
            font-size: .85rem;
            color: #64748b;
        }

        .nyc-hidden {
            opacity: .55;
        }
    </style>
@endsection

@section('content')
    <div class="content-wrapper">

        <div class="content-header">
            <div class="container-fluid d-flex flex-wrap justify-content-between align-items-center">
                <h1 class="m-0">New Year cards</h1>
                <form method="GET" class="form-inline mt-2 mt-md-0">
                    <input type="search" name="q" value="{{ $q }}" class="form-control mr-2"
                        placeholder="Search name, designation, greeting">
                    <button class="btn btn-danger">Search</button>
                </form>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="row">
                    <div class="col-md-4">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>{{ number_format($totals['cards']) }}</h3>
                                <p>Cards saved</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ number_format($totals['downloads']) }}</h3>
                                <p>Downloads</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ number_format($totals['shares']) }}</h3>
                                <p>Social shares</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th width="90">Card</th>
                                    <th>Name / designation</th>
                                    <th>Greeting</th>
                                    <th width="90">Design</th>
                                    <th width="110">Downloads / shares</th>
                                    <th width="120">Created</th>
                                    <th width="200">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($cards as $card)
                                    <tr class="{{ $card->is_public ? '' : 'nyc-hidden' }}">
                                        <td>
                                            <a href="{{ asset($card->image) }}" target="_blank">
                                                <img src="{{ asset($card->image) }}" class="nyc-thumb" alt="">
                                            </a>
                                        </td>
                                        <td>
                                            <strong>{{ $card->name }}</strong><br>
                                            <small>{{ $card->designation }}</small>
                                            @unless ($card->is_public)
                                                <br><span class="badge badge-secondary">Hidden</span>
                                            @endunless
                                        </td>
                                        <td class="nyc-greeting">{{ $card->greeting }}</td>
                                        <td>{{ ucfirst($card->design) }}</td>
                                        <td>{{ $card->downloads }} / {{ $card->shares }}</td>
                                        <td>{{ $card->created_at->format('d M Y H:i') }}</td>
                                        <td>
                                            @if ($card->is_public)
                                                <a href="{{ route('new-year-card.show', $card) }}" target="_blank"
                                                    class="btn btn-sm btn-info mb-1">View</a>
                                            @endif
                                            <form action="{{ route('admin.new-year-cards.toggle', $card) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-warning mb-1">
                                                    {{ $card->is_public ? 'Hide' : 'Show' }}
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.new-year-cards.destroy', $card) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Delete this card and its image for good?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger mb-1">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">No cards yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($cards->hasPages())
                        <div class="card-footer">{{ $cards->links('pagination::bootstrap-4') }}</div>
                    @endif
                </div>

            </div>
        </section>
    </div>
@endsection
