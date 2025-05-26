<form method="POST" action="{{ $action }}">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif

    @php $p = $parroquia ?? null; @endphp

    <input type="hidden" name="estado_par" value="{{ old('estado_par', $p->estado_par ?? 'activo') }}">
    <input type="hidden" name="coordenadas" id="coordenadas" value="{{ old('coordenadas', $p->coordenadas ?? '') }}">

    <div class="row">
        {{-- Columna izquierda: campos --}}
        <div class="col-md-4">
            <div class="input-style-1 mb-3">
                <label>Nombre</label>
                <input type="text" name="nom_par"
                    value="{{ old('nom_par', $p->nom_par ?? '') }}" required>
            </div>

            <div class="input-style-1 mb-3">
                <label>Teléfono</label>
                <input type="text" name="telefono_par"
                    value="{{ old('telefono_par', $p->telefono_par ?? '') }}" required>
            </div>

            <div class="select-style-1 mb-3">
                <label>Parroquia</label>
                <div class="select-position">
                    <select name="id_capilla" class="form-control">
                        <option value="">Seleccione</option>
                        @foreach($capillas as $capilla)
                            <option value="{{ $capilla->id }}" {{ old('id_capilla', $p->id_capilla ?? '') == $capilla->id ? 'selected' : '' }}>
                                {{ $capilla->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="input-style-1 mb-3">
                <label>Calle</label>
                <input type="text" name="calle_par" id="calle_par"
                    class="form-control" value="{{ old('calle_par', $p->calle_par ?? '') }}" required>
            </div>

            <div class="input-style-1 mb-3">
                <label>País</label>
                <input type="text" name="pais_par" id="pais_par"
                    value="{{ old('pais_par', $p->pais_par ?? '') }}" required>
            </div>

            <div class="input-style-1 mb-3">
                <label>Ciudad</label>
                <input type="text" name="ciudad_par" id="ciudad_par"
                    value="{{ old('ciudad_par', $p->ciudad_par ?? '') }}" required>
            </div>

            <div class="input-style-1 mb-3">
                <label>Provincia</label>
                <input type="text" name="provincia_par" id="provincia_par" 
                    value="{{ old('provincia_par', $p->provincia_par ?? '') }}" required>
            </div>
            
            <div class="input-style-1 mb-3">
                <label>Municipio</label>
                <input type="text" name="municipio_par" id="municipio_par" 
                    value="{{ old('municipio_par', $p->municipio_par ?? '') }}" required>
            </div>
        </div>

        {{-- Columna derecha: mapa y buscador --}}
        <div class="col-md-8">
            <div class="input-style-1 mb-3">
                <label>Buscar dirección</label>
                <input id="buscador-direccion" type="text" class="form-control"
                    placeholder="Busca una calle o capilla...">
            </div>

            <div class="mb-3">
                <label>Mapa</label>
                <div id="map" style="height: 380px; width: 100%; border: 1px solid #ccc;"></div>
            </div>
        </div>
    </div>

    {{-- Botones --}}
    <div class="mt-4">
        <button type="submit" class="btn btn-primary me-2">
            {{ $method === 'POST' ? 'Registrar' : 'Actualizar' }}
        </button>
        <a href="{{ route('parroquias.index') }}" class="btn btn-secondary">Volver Atrás</a>
    </div>
</form>

{{-- Google Maps Script --}}
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyATIq7Vz3BFh3FQf6Ve3hK5WKjrxdxWXRI&libraries=places&callback=initMap" async defer></script>
<script>
    let map;
    let marker;
    let geocoder;

    function initMap() {
        let coordenadasInput = document.getElementById("coordenadas").value;
        let defaultLocation = { lat: -16.5, lng: -68.15 }; // valor por defecto

        if (coordenadasInput) {
            const coords = coordenadasInput.split(',');
            defaultLocation = {
                lat: parseFloat(coords[0]),
                lng: parseFloat(coords[1])
            };
        }

        map = new google.maps.Map(document.getElementById("map"), {
            zoom: 14,
            center: defaultLocation,
            disableDefaultUI: true,
            zoomControl: false,
            mapTypeControl: false,
            streetViewControl: false,
            fullscreenControl: false,
        });

        marker = new google.maps.Marker({
            position: defaultLocation,
            map: map,
            draggable: true,
        });

        geocoder = new google.maps.Geocoder();
        
        // Autocomplete para el buscador
        const input = document.getElementById("buscador-direccion");
        const autocomplete = new google.maps.places.Autocomplete(input);
        autocomplete.bindTo("bounds", map);

        autocomplete.addListener("place_changed", function () {
            const place = autocomplete.getPlace();
            if (!place.geometry) {
                alert("No se encontró la ubicación.");
                return;
            }

            // Centra y coloca el marcador
            map.setCenter(place.geometry.location);
            marker.setPosition(place.geometry.location);

            updateAddress(place.geometry.location);
        });

        // Click en mapa
        map.addListener("click", function (event) {
            marker.setPosition(event.latLng);
            updateAddress(event.latLng);
        });

        // Arrastrar marcador
        marker.addListener("dragend", function () {
            updateAddress(marker.getPosition());
        });
    }

    function updateAddress(latlng) {
    geocoder.geocode({ location: latlng }, function (results, status) {
        if (status === "OK" && results[0]) {
            const components = results[0].address_components;

            let calle = "";
            let pais = "";
            let ciudad = "";
            let municipio = "";
            let provincia = "";

            components.forEach(component => {
                if (component.types.includes("route")) {
                    calle = component.long_name; // solo nombre de la calle
                }
                if (component.types.includes("country")) {
                    pais = component.long_name;
                }
                if (component.types.includes("locality")) {
                    ciudad = component.long_name;
                }
                if (component.types.includes("administrative_area_level_2")) {
                    municipio = component.long_name;
                }
                if (component.types.includes("administrative_area_level_1")) {
                    provincia = component.long_name;
                }
            });

            // Fallback si no encuentra "route"
            if (!calle) {
                calle = results[0].formatted_address;
            }

            document.getElementById("calle_par").value = calle;
            document.getElementById("pais_par").value = pais;
            document.getElementById("ciudad_par").value = ciudad;
            document.getElementById("municipio_par").value = municipio;
            document.getElementById("provincia_par").value = provincia;
            document.getElementById("coordenadas").value = latlng.lat() + "," + latlng.lng();
        }
    });
}
</script>

