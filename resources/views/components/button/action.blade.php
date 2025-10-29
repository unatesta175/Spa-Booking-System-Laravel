@props(['event'])
<div class="wrapperButton relative">
    <div class="actionButton">
        <input id="triggerButton" class="triggerButton" type="checkbox" />
        <label for="triggerButton" class="animated fadeInUp"></label>
        <a target="_blank" href="/rekod/kemaskini/{{ $event->order->order_id }}" class="one bx bx-edit bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700"></a>
        <a target="_blank" href="/rekod/rsvp/{{ $event->order->order_id }}" class="two bx bx-receipt bg-gradient-to-r from-cyan-500 via-cyan-600 to-cyan-700"></a>
        <a target="_blank" href="/rekod/guestbook/{{ $event->order->order_id }}" class="three bx bx-book bg-gradient-to-r from-yellow-500 via-yellow-600 to-yellow-700"></a>
    </div>
</div>
