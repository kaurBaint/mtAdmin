<?php include('../config.php');

$date = mysqli_real_escape_string($con,$_POST['date']);  
            $select_val = mysqli_query($con,"SELECT * FROM wallet_history where remark = 'Points Added By Admin '  and date='$date'  ORDER BY id DESC");
         
if(mysqli_num_rows($select_val) > 0){
    ?>
    <div class="col-12">

			<div class="card">

				<div class="card-body">

					<h4 class="card-title">User Auto Deposit List
					</h4>

					<div class="table-responsive">

						<table id="winList" class="table table-striped table-bordered">

							<thead> 

								<tr>
                                    <th>Date</th>
                                    <th>User Phone</th>
									<th>User Name</th>
                                    <th>Amount</th> 

								</tr>

							</thead>

							<tbody id="result_data">

							<?php 
						            while($select = mysqli_fetch_array($select_val)){
    						            ?>
    						                <tr>
    						                    <td><?php echo $select['date'];?> <?php echo $select['time'];?></td>
    						                    <td><?php echo $select['phone_number'];?></td>
    						                    <td><?php $select_u = mysqli_fetch_array(mysqli_query($con,"SELECT * FROM user_info WHERE phone ='$select[phone_number]' ")); echo $select_u['name'];?>  <a href="view-user.php?id=<?php echo $select_u['id'];?>"><i class="fa fa-external-link" aria-hidden="true"></i></a></td>
    						            
    						                    <td><?php echo $select['amount'];?></td>
    						                   
    						                </tr>
    						            <?php
						            }
						        ?>

							</tbody>

						</table>

					</div>

				</div>

			</div>

		</div>
    <?php
    
}else{
    //echo mysqli_error($con);
    echo "No Withdraw Request Found!!";
}

?>