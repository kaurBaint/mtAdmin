<?php
include('../config.php');
$date = mysqli_real_escape_string($con, $_POST['date']);

// Join both tables at once — no extra query inside the loop
$query = "
    SELECT rc.*, gm.open_time, gm.close_time 
    FROM result_chart rc
    LEFT JOIN games_management gm ON rc.game_name = gm.games_name
    WHERE rc.date = '$date' 
    AND rc.open_panna != '' 
    AND rc.open_digit != ''
    ORDER BY gm.open_time ASC
";

$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) > 0) {
?>
<div class="container-fluid">
  <div class="row row_col">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Result Declaration</h4>
          <div class="table-responsive m-t-10">
            <table class="table table-bordered table-striped" id="resultHistory">
              <thead>
                <tr>
                  <th>Game Name</th>
                  <th>Open Time</th>
                  <th>Close Time</th>
                  <th>Open Result</th>
                  <th>Close Result</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) {
                    $open_panna = htmlspecialchars($row['open_panna']);
                    $open_digit = htmlspecialchars($row['open_digit']);
                    $close_panna = $row['close_panna'] !== '' ? htmlspecialchars($row['close_panna']) : '***';
                    $close_digit = $row['close_digit'] !== '' ? htmlspecialchars($row['close_digit']) : '*';
                ?>
                <tr>
                  <td><?php echo htmlspecialchars($row['game_name']); ?></td>
                  <td><?php echo $row['open_time'] ?: '<span class="text-danger">Not Found</span>'; ?></td>
                  <td><?php echo $row['close_time'] ?: '<span class="text-danger">Not Found</span>'; ?></td>
                  <td>
                    <span class="sub_s"><?php echo $open_panna; ?></span>
                    <span class="hyphen">-</span>
                    <span class="sub_s"><?php echo $open_digit; ?></span>
                    <a href="delete/delete-open-result1.php?id=<?php echo $row['id']; ?>"
                       onclick="return confirm('Delete this open result?')"
                       class="badge badge-danger">Delete</a>
                  </td>
                  <td>
                    <span class="sub_s"><?php echo $close_digit; ?></span>
                    <span class="hyphen">-</span>
                    <span class="sub_s"><?php echo $close_panna; ?></span>
                    <?php if (!empty($row['close_panna'])) { ?>
                      <a href="delete/delete-close-result1.php?id=<?php echo $row['id']; ?>"
                         onclick="return confirm('Delete this close result?')"
                         class="badge badge-danger">Delete</a>
                    <?php } ?>
                  </td>
                </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
} else {
  echo "<div class='alert alert-warning text-center'>No Result Found for <strong>$date</strong></div>";
}
?>
