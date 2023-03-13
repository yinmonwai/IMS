{{$countries->whereIn('id', explode(',', $val->countries_id))->map->CountryName->join(', ')}}
