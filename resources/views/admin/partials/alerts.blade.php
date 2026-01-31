@if(session('success'))
  <div role="status" style="margin-bottom:14px">
    <div class="card" style="border-left:4px solid #10b981; padding:12px 16px; background:#f6fffa; color:#065f46">{{ session('success') }}</div>
  </div>
@endif

@if(session('error'))
  <div role="alert" style="margin-bottom:14px">
    <div class="card" style="border-left:4px solid #ef4444; padding:12px 16px; background:#fff5f5; color:#991b1b">{{ session('error') }}</div>
  </div>
@endif

@if($errors->any())
  <div role="alert" aria-live="assertive" style="margin-bottom:14px">
    <div class="card" style="border-left:4px solid #f59e0b; padding:12px 16px; background:#fffaf0; color:#92400e">
      <strong>There were some problems with your submission</strong>
      <ul style="margin:8px 0 0 18px; color:inherit">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  </div>
@endif
