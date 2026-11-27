@if ($errors->any())
<div class="container-fluid mt-2">
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

@if(isset($content))
@include($content)
@endif
