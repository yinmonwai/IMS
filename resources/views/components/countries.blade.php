{{$countries->whereIn('id', $val->countries_id)->map->CountryName->join(', ')}}
