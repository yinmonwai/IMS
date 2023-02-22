@foreach ($countries->whereIn('id', explode(',', $val->countries_id)) as $country)
    <div class="badge bg-primary badge-sm">{{$country->CountryName}}</div>
@endforeach
