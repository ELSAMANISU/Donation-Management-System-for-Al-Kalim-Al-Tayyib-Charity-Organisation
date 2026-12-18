<x-app-layout>
  <link rel="stylesheet" href="{{ asset('css/admin-reviews.css') }}">
  <div class="review-desk">
    <h1><x-admin-label label="reviews"/></h1>
    @if(session('review_updated'))<p role="status"><x-admin-label label="rvUpdated"/></p>@endif
    <div class="review-summary">
      @foreach(['rvTotal'=>$counts->sum(),'rvStatepending'=>$counts->get('pending',0),'rvStateapproved'=>$counts->get('approved',0),'rvInactive'=>$counts->get('hidden',0)+$counts->get('rejected',0)] as $label=>$value)
        <div><x-admin-label :label="$label"/><strong>{{ $value }}</strong></div>
      @endforeach
    </div>
    <form class="review-filter" action="{{ route('admin.reviews.index') }}">
      <label><x-admin-label label="rvName"/><input name="name" maxlength="60" value="{{ request('name') }}"></label>
      <label><x-admin-label label="rvStatus"/>
        <select name="status">
          @foreach(['', ...\App\Models\Review::STATUSES] as $state)
            @php($key = $state ? 'rvState'.$state : 'rvAll')
            <option value="{{ $state }}" data-admin-label="{{ $key }}" @selected(request('status')===$state)>{{ __('administration.'.$key) }}</option>
          @endforeach
        </select>
      </label>
      <label><x-admin-label label="rvRating"/>
        <select name="rating">
          <option value="" data-admin-label="rvAll">{{ __('administration.rvAll') }}</option>
          @foreach(range(5,1) as $n)<option value="{{ $n }}" @selected(request('rating')==$n)>{{ $n }} ★</option>@endforeach
        </select>
      </label>
      <button><x-admin-label label="rvFilter"/></button>
    </form>
    <div class="review-table">
      <table>
        <thead><tr>
          @foreach(['rvName','rvRating','rvText','rvDate','rvStatus','rvActions'] as $label)
            <th><x-admin-label :label="$label"/></th>
          @endforeach
        </tr></thead>
        <tbody>
          @forelse($reviews as $row)
            <tr>
              <td><bdi>{{ $row->display_name }}</bdi></td>
              <td><span class="review-rating">{{ $row->rating }} ★</span></td>
              <td>
                <p dir="auto">{{ Str::limit($row->comment,90) }}</p>
                @if(mb_strwidth($row->comment)>90)
                  <details><summary><x-admin-label label="rvRead"/></summary><p dir="auto">{{ $row->comment }}</p></details>
                @endif
              </td>
              <td>{{ $row->created_at->format('Y-m-d H:i') }}</td>
              <td><span class="review-badge {{ $row->status }}"><x-admin-label :label="'rvState'.$row->status"/></span></td>
              <td>
                <form method="post" action="{{ route('admin.reviews.moderate',$row) }}">
                  @csrf
                  <input type="hidden" name="revision" value="{{ $row->revision }}">
                  @foreach($row->actions() as $action)
                    <button name="action" value="{{ $action }}"><x-admin-label :label="$action==='approved' && $row->status==='hidden' ? 'rvRestore' : 'rv'.$action"/></button>
                  @endforeach
                  <button name="action" value="delete"><x-admin-label label="rvDelete"/></button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6"><x-admin-label label="rvEmpty"/></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <span hidden id="review-confirm"><x-admin-label label="rvConfirm"/></span>
    @if($reviews->previousPageUrl())<a href="{{ $reviews->previousPageUrl() }}"><x-admin-label label="rvBack"/></a>@endif
    @if($reviews->nextPageUrl())<a href="{{ $reviews->nextPageUrl() }}"><x-admin-label label="rvNext"/></a>@endif
  </div>
  <script>
    document.querySelector('.review-table').addEventListener('submit', event => {
        if (event.submitter?.value !== 'approved' && !confirm(document.getElementById('review-confirm').textContent)) event.preventDefault();
    });
  </script>
</x-app-layout>
