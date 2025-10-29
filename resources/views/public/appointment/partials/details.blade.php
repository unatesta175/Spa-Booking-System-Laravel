<input type="text" hidden id="durationparser" readonly value="{{ $service->duration + 30 }}">
<input type="text" hidden id="servicename" readonly value="{{ $service->name }}">
<input type="text" hidden id="clientname" readonly value="{{ $client->name }}">
<input type="text" hidden id="staffname" readonly value="{{ $staff->name }}">
<input type="text" hidden id="duration" value="{{ $formattedDuration }}">



