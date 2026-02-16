@extends('app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    {{ __('Batch Details') }} - {{ $batch->name }}
                    <a href="{{ route('batches.print', $batch) }}" class="btn btn-sm btn-success float-end">{{ __('Print PDF') }}</a>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5>{{ __('Statistics') }}</h5>
                            <ul class="list-unstyled">
                                <li><strong>{{ __('Total Cards') }}:</strong> {{ $stats['total_cards'] ?? 0 }}</li>
                                <li><strong>{{ __('Created') }}:</strong> {{ $stats['created_at'] ?? 'N/A' }}</li>
                                <li><strong>{{ __('Status') }}:</strong> {{ $stats['status'] ?? 'N/A' }}</li>
                            </ul>
                        </div>
                    </div>
                    
                    <h5>{{ __('Cards') }}</h5>
                    @if(count($cards) > 0)
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('Username') }}</th>
                                    <th>{{ __('Password') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cards as $card)
                                    <tr>
                                        <td>{{ $card->id }}</td>
                                        <td>{{ $card->username }}</td>
                                        <td>{{ str_repeat('*', strlen($card->password)) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $cards->links() }}
                    @else
                        <p>{{ __('No cards in this batch') }}</p>
                    @endif
                    
                    <div class="mt-3">
                        <a href="{{ route('batches.index') }}" class="btn btn-secondary">{{ __('Back to Batches') }}</a>
                        <form method="POST" action="{{ route('batches.destroy', $batch) }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">{{ __('Delete Bundle') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
