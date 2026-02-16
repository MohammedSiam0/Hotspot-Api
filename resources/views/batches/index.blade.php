@extends('app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Batches List') }}</div>
                <div class="card-body">
                    @if(count($batches) > 0)
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Cards Count') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($batches as $batch)
                                    <tr>
                                        <td>{{ $batch->id }}</td>
                                        <td>{{ $batch->name }}</td>
                                        <td>{{ $batch->cards_count }}</td>
                                        <td>{{ $batch->status }}</td>
                                        <td>
                                            <a href="{{ route('batches.show', $batch) }}" class="btn btn-sm btn-info">{{ __('View') }}</a>
                                            <a href="{{ route('batches.print', $batch) }}" class="btn btn-sm btn-success">{{ __('Print') }}</a>
                                            <form method="POST" action="{{ route('batches.destroy', $batch) }}" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">{{ __('Delete') }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $batches->links() }}
                    @else
                        <p>{{ __('No batches found') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
