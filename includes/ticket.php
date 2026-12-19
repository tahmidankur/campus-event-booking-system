<?php
// One booking drawn as an event wristband: a coloured band across the top (cut when cancelled),
// the booking details below it, and a stub with the reference and barcode.
// Used by booking-confirmation.php and my-bookings.php.
// Expects $booking with: id, title, event_id, event_date, event_time, category, category_id, venue, tickets, status.
// $showCancel = true adds the "Cancel booking" button.
$ticketBand = categoryInk($booking['category'], $booking['category_id']);
$ticketPast = $booking['event_date'] < date('Y-m-d');
$ticketCancelled = $booking['status'] == 'Cancelled';
$ticketClass = $ticketCancelled ? ' is-cancelled' : ($ticketPast ? ' is-past' : '');
$ticketPrint = 'CB-' . $booking['id'] . ' · Admit ' . $booking['tickets'] . ' · ' . $booking['title'];
?>
<article class="ticket band-<?php echo $ticketBand; ?><?php echo $ticketClass; ?>" aria-label="Booking CB-<?php echo $booking['id']; ?>">
  <!-- The wristband itself (decoration only): printed text, punch holes and the snap tab -->
  <div class="wristband" aria-hidden="true">
    <span class="wristband-print"><?php echo e($ticketPrint); ?></span>
    <?php if ($ticketCancelled): ?><span class="wristband-cut"></span><?php endif; ?>
    <span class="wristband-snap"></span>
  </div>

  <div class="ticket-body">
    <span class="datebox" aria-hidden="true"><span class="day"><?php echo date('d', strtotime($booking['event_date'])); ?></span><span class="mon"><?php echo date('M', strtotime($booking['event_date'])); ?></span></span>

    <div class="ticket-main">
      <p class="ticket-cat"><span class="cat-dot"><?php echo e($booking['category']); ?></span><span><?php echo eventNumber($booking['event_id']); ?></span></p>
      <h3><a href="event-details.php?id=<?php echo $booking['event_id']; ?>"><?php echo e($booking['title']); ?></a></h3>
      <p class="meta">
        <span><?php echo icon('calendar'); ?><?php echo date('D j M Y', strtotime($booking['event_date'])); ?></span>
        <span><?php echo icon('clock'); ?><?php echo date('g:i A', strtotime($booking['event_time'])); ?></span>
        <span><?php echo icon('pin'); ?><?php echo e($booking['venue']); ?></span>
        <span><?php echo icon('users'); ?><?php echo $booking['tickets']; ?> <?php echo $booking['tickets'] == 1 ? 'place' : 'places'; ?> for <?php echo e($_SESSION['user_name']); ?></span>
      </p>
      <div class="ticket-status">
        <?php if ($ticketCancelled): ?>
          <span class="tag bad"><?php echo icon('close'); ?>Cancelled · places released</span>
        <?php elseif ($ticketPast): ?>
          <span class="tag off">Event ended</span>
        <?php else: ?>
          <span class="tag ok"><?php echo icon('check'); ?>Confirmed · <?php echo relativeDay($booking['event_date']); ?></span>
        <?php endif; ?>
        <?php if (!empty($showCancel) && !$ticketCancelled && !$ticketPast): ?>
          <a class="button ghost small" href="booking-confirmation.php?id=<?php echo $booking['id']; ?>"><?php echo icon('eye'); ?>Show ticket</a>
          <form method="post" action="my-bookings.php" data-confirm="Your <?php echo $booking['tickets'] == 1 ? 'place' : 'places'; ?> for <?php echo e($booking['title']); ?> will be released for other students." data-confirm-title="Cancel this booking?">
            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>" />
            <button class="ghost small" type="submit"><?php echo icon('close'); ?>Cancel booking</button>
          </form>
        <?php endif; ?>
      </div>
    </div>

    <div class="ticket-stub">
      <div><span class="label">Reference</span><span class="ref">CB-<?php echo $booking['id']; ?></span></div>
      <?php echo barcodeSvg('CB-' . $booking['id']); ?>
      <div><span class="label">Admit</span><strong><?php echo $booking['tickets']; ?> · free</strong></div>
    </div>
  </div>
</article>
