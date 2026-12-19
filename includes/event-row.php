<?php
// One event as a list row (used on the home page).
// Expects $event with: id, title, category, category_id, venue, event_date, event_time, capacity, booked.
$rowBand = categoryInk($event['category'], $event['category_id']);
$rowLeft = $event['capacity'] - $event['booked'];
?>
<a class="event-row band-<?php echo $rowBand; ?>" href="event-details.php?id=<?php echo $event['id']; ?>">
  <span class="datebox" aria-hidden="true"><span class="day"><?php echo date('d', strtotime($event['event_date'])); ?></span><span class="mon"><?php echo date('M', strtotime($event['event_date'])); ?></span></span>
  <div class="row-text">
    <h3><?php echo e($event['title']); ?></h3>
    <span class="meta">
      <span class="cat-dot"><?php echo e($event['category']); ?></span>
      <span class="number"><?php echo eventNumber($event['id']); ?></span>
      <span><?php echo icon('clock'); ?><?php echo date('D j M', strtotime($event['event_date'])); ?> · <?php echo date('g:i A', strtotime($event['event_time'])); ?></span>
      <span><?php echo icon('pin'); ?><?php echo e($event['venue']); ?></span>
    </span>
  </div>
  <div class="row-meter">
    <span class="meter<?php if ($rowLeft <= 0) echo ' full'; ?>" style="--fill: <?php echo fillPercent($event['booked'], $event['capacity']); ?>%"></span>
    <span class="meter-label"><span class="<?php echo $rowLeft <= max(5, $event['capacity'] * 0.15) ? 'low' : ''; ?>"><?php echo placesLabel($rowLeft, $event['capacity']); ?></span></span>
  </div>
</a>
