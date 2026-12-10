<div>
    <h1 style="width:100px ;">Welcome : {{ $name }}</h1>
    @foreach ($data as $job )
    <div style="color: rebeccapurple ;">
        {{ $job['job'] }} : {{ $job['salary'] }}
    </div>

    @endforeach
</div>
