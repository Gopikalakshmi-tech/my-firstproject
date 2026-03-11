// ==============================
// Delete Customer
// ==============================

function deleteCustomer(id){

if(confirm("Delete this customer?")){

$.ajax({

url:"ajax/delete_customer.php",
type:"POST",
data:{id:id},

success:function(response){

alert(response);
loadCustomers();

}

});

}

}


// ==============================
// Show Sections (SPA Style)
// ==============================

function showSection(id){

// hide all sections
$(".section").hide();

// show selected section
$("#"+id).show();

// smooth scroll with offset (bottom menu avoid)
$('html, body').animate({
scrollTop: $("#"+id).offset().top - 30
},500);

}


// ==============================
// Load Customers List
// ==============================

function loadCustomers(){

$.ajax({

url:"ajax/get_customers.php",

success:function(data){

$("#customersTable").html(data);

}

});

}


// ==============================
// Load Items List
// ==============================

function loadItems(){

$.ajax({

url:"ajax/get_items.php",

success:function(data){

$("#itemsTable").html(data);

}

});

}


// ==============================
// Load Due List
// ==============================

function loadDue(){

$.ajax({

url:"ajax/get_due.php",

success:function(data){

$("#dueTable").html(data);

}

});

}


// ==============================
// When Page Ready
// ==============================

$(document).ready(function(){

// Auto load dashboard data if needed
loadCustomers();


// ==============================
// Customer Search
// ==============================

$(document).on("keyup","#searchCustomer",function(){

var value=$(this).val().toLowerCase();

$("#customersTable tr").filter(function(){

$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);

});

});


// ==============================
// Add Customer
// ==============================

$("#customerForm").submit(function(e){

e.preventDefault();

$.ajax({

url:"ajax/add_customer.php",
type:"POST",
data:$(this).serialize(),

success:function(response){

$("#custMsg").html(response);

$("#customerForm")[0].reset();

// reload customers list
loadCustomers();

}

});

});


// ==============================
// Add Item
// ==============================

$("#itemForm").submit(function(e){

e.preventDefault();

$.ajax({

url:"ajax/add_item.php",
type:"POST",
data:$(this).serialize(),

success:function(response){

$("#itemMsg").html(response);

$("#itemForm")[0].reset();

loadItems();

}

});

});


// ==============================
// Add Transaction
// ==============================

$("#transactionForm").submit(function(e){

e.preventDefault();

$.ajax({

url:"ajax/add_transaction.php",
type:"POST",
data:$(this).serialize(),

success:function(response){

$("#transMsg").html(response);

$("#transactionForm")[0].reset();

loadDue();

}

});

});

});