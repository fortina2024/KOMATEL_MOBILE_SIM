<span class="cursor-help text-primary-600 hover:underline" title="Voir les détails">
    {{ $device->nom }}
    <div class="hidden group-hover:block absolute z-10 bg-white p-4 shadow-md border rounded">
        <strong>Nom :</strong> {{ $device->nom }}<br>
        <strong>IMEI :</strong> {{ $device->imei }}<br>
        <strong>Numéro série :</strong> {{ $device->numero_serie }}<br>
        <strong>Fournisseur :</strong> {{ $device->fournisseur }}
    </div>
</span>
