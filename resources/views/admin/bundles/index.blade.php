@extends('admin.layouts.app')

@section('title', 'Bundles — Admin')

@section('content')
  <div class="admin-header">
    <div>
      <h2 style="margin:0;font-size:20px">Bundles</h2>
      <div class="muted">Manage site bundles</div>
    </div>

    <div>
      <a class="btn" href="{{ route('admin.bundles.create') }}">Add Bundle</a>
    </div>
  </div>

  <div class="card table-wrapper" aria-live="polite">
    @if($bundles->isEmpty())
      <div style="padding:36px;text-align:center;color:#64748b">
        No bundles yet — <a href="{{ route('admin.bundles.create') }}">create the first bundle</a>.
      </div>
    @else
      <table class="admin-table" role="table">
        <thead>
          <tr>
            <th style="width:84px">Image</th>
            <th>Title</th>
            <th style="width:160px">Details</th>
            <th style="width:160px">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($bundles as $bundle)
            <tr>
              <td>
                @if($bundle->feature_image_url)
                  <img src="{{ $bundle->feature_image_url }}" alt="{{ $bundle->title }}" style="height:56px;width:84px;border-radius:8px;object-fit:cover">
                @else
                  <div style="height:56px;width:84px;border-radius:8px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;color:#9aa5b1">—</div>
                @endif
              </td>

              <td>
                <div style="font-weight:600">{{ $bundle->title }}</div>
                <div class="muted" style="margin-top:6px">{{ \Illuminate\Support\Str::limit($bundle->description, 80) }}</div>
              </td>

              <td>
                <div><strong>{{ $bundle->number_of_courses }}</strong> courses</div>
                <div style="margin-top:6px">Price: <strong>{{ number_format($bundle->price, 2) }}</strong></div>
                @if($bundle->expires_on)
                  <div class="muted" style="margin-top:6px">Expires: {{ $bundle->expires_on->toDateString() }}</div>
                @endif
              </td>

              <td>
                <a class="link" href="{{ route('admin.bundles.edit', $bundle) }}">Edit</a>

                <form class="inline" method="POST" action="{{ route('admin.bundles.destroy', $bundle) }}" style="display:inline">
                  @csrf @method('DELETE')
                  <button class="link" onclick="return confirm('Delete this bundle?')">Delete</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>

  @if(method_exists($bundles, 'links'))
    {{ $bundles->links() }}
  @endif
@endsection
