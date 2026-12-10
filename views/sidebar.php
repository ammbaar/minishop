<div id="sidebar-wrapper">
	<ul class="sidebar-nav nav-pills nav-stacked" id="menu">
		<li style="color:#333;"><span class="fa-stack fa-lg pull-left"><i class="fa fa-user fa-stack-1x"></i></span> <?php echo $_SESSION["username"]; ?></li>
		<li role="separator" class="divider" style="border:1px solid #333;"></li>
		<li ng-class="{'active': menu==='menu1'}"><a href="../pages/order_list.php"><span class="fa-stack fa-lg pull-left"><i class="fa fa-th-large fa-stack-1x"></i></span> Order List</a></li>
		<li ng-class="{'active': menu==='menu2'}">
			<a href="#"><span class="fa-stack fa-lg pull-left"><i class="fa fa-folder fa-stack-1x"></i></span> Product</a>
			<ul class="nav-pills nav-stacked" style="list-style-type:none;">
				<li></li>
				<li ng-class="{'active': submenu==='menu21'}"><a href="../pages/product_category.php"><span class="fa-stack fa-lg pull-left"><i class="fa fa-caret-right fa-stack-1x"></i></span> Product Category</a></li>
				<li ng-class="{'active': submenu==='menu22'}"><a href="../pages/product_list.php"><span class="fa-stack fa-lg pull-left"><i class="fa fa-caret-right fa-stack-1x"></i></span> Product List</a></li>
			</ul>
		</li>
		<li><a href="../logout.php" onclick="return confirm('Are you sure you want to quit this application?')"><span class="fa-stack fa-lg pull-left"><i class="fa fa-sign-out fa-stack-1x"></i></span> Log Out</a></li>
	</ul>
</div>

<script type="text/javascript">
	$("#menu-toggle").click(function(e) {
		e.preventDefault();
		$("#wrapper").toggleClass("toggled");
	});
	$("#menu-toggle-2").click(function(e) {
		e.preventDefault();
		$("#wrapper").toggleClass("toggled-2");
		$('#menu ul').hide();
	});

	function initMenu() {
		$('#menu ul').hide();
		$('#menu ul').children('.current').parent().show();
		$('#menu li a').click(
			function() {
				var checkElement = $(this).next();
				if ((checkElement.is('ul')) && (checkElement.is(':visible'))) {
					return false;
				}
				if ((checkElement.is('ul')) && (!checkElement.is(':visible'))) {
					$('#menu ul:visible').slideUp('normal');
					checkElement.slideDown('normal');
					return false;
				}
			}
		);
	}
	$(document).ready(function() {
		initMenu();
	});
</script>
