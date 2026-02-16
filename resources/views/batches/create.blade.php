@extends('app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Create New Batch') }}</div>
                <div class="card-body">
                    <p>{{ __('Remaining Cards') }}: {{ $remainingCards }}</p>
                    
                    <form method="POST" action="{{ route('batches.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="form-group mb-3">
                            <label for="batch_name">{{ __('Batch Name') }}</label>
                            <input type="text" name="batch_name" id="batch_name" class="form-control" placeholder="Enter batch name">
                            @error('batch_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="file">{{ __('Upload File') }} (PDF, CSV, TXT)</label>
                            <input type="file" name="file" id="file" class="form-control" required accept=".pdf,.csv,.txt">
                            @error('file')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <button type="submit" class="btn btn-primary">{{ __('Upload & Process') }}</button>
                        <a href="{{ route('batches.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
