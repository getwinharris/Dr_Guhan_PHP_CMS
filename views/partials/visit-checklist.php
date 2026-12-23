<details class="visit-prep">
    <summary>
        <?php $careIcon='calendar'; require __DIR__.'/care-icon.php'; ?>
        Your visit checklist
        <span class="visit-prep__count" role="status" hidden></span>
    </summary>
    <div class="visit-prep__items">
        <small>These ticks stay on this page and are never sent to the clinic.</small>
        <label><input type="checkbox" autocomplete="off"> <span>Confirm the time and location with the team.</span></label>
        <label><input type="checkbox" autocomplete="off"> <span>Gather any reports or scans you want to discuss.</span></label>
        <label><input type="checkbox" autocomplete="off"> <span>Write down your questions for Dr. Guhan.</span></label>
    </div>
</details>
<script src="/assets/practice-visit.js?v=<?= filemtime(app_path('assets/practice-visit.js')) ?>" defer></script>
