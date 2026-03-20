
// HR 

let toggleButton = document.getElementById('paysheetsbtn');
let hrTable = document.getElementById('hrTable');
let hiddenMessage = document.getElementById('paysheets');

toggleButton.addEventListener('click', function() {
   
        hrTable.style.display = 'none';  
        hiddenMessage.style.display = 'block';  
        promotions.style.display = 'none';  
        shiftshedule.style.display = 'none';  
        interviews.style.display = 'none';  



    
});


let promotionbtn = document.getElementById('promotionbtn');
let promotions = document.getElementById('promotions');

promotionbtn.addEventListener('click', function() {
    
        hrTable.style.display = 'none';  
        promotions.style.display = 'block';  
        hiddenMessage.style.display = 'none';  
        // workorders.style.display = 'none';  
        shiftshedule.style.display = 'none';  
        interviews.style.display = 'none';  




});


// let workordersbtn = document.getElementById('workordersbtn');
// let workorders = document.getElementById('workorders');

// workordersbtn.addEventListener('click', function() {
    
//         hrTable.style.display = 'none';  
//         // workorders.style.display = 'block';  
//         hiddenMessage.style.display = 'none';  
//         promotions.style.display = 'none';  
//         shiftshedule.style.display = 'none';  
//         interviews.style.display = 'none';  



// });


let shiftshedulebtn = document.getElementById('shiftshedulebtn');
let shiftshedule = document.getElementById('shiftshedule');

shiftshedulebtn.addEventListener('click', function() {
    
        hrTable.style.display = 'none';  
        // workorders.style.display = 'none';  
        hiddenMessage.style.display = 'none';  
        promotions.style.display = 'none';  
        shiftshedule.style.display = 'block';  
        interviews.style.display = 'none';  



});

let interviewsbtn = document.getElementById('interviewsbtn');
let interviews = document.getElementById('interviews');

interviewsbtn.addEventListener('click', function() {
    
        hrTable.style.display = 'none';  
        // workorders.style.display = 'none';  
        hiddenMessage.style.display = 'none';  
        promotions.style.display = 'none';  
        shiftshedule.style.display = 'none';  
        interviews.style.display = 'block';  



});

let hr2Table = document.getElementById('hr2Table');

let oppbtn = document.getElementById('oppbtn');
let opp = document.getElementById('opp');

oppbtn.addEventListener('click', function() {
    
        hrTable.style.display = 'none';  
        // workorders.style.display = 'none';  
        hiddenMessage.style.display = 'none';  
        promotions.style.display = 'none';  
        shiftshedule.style.display = 'none';  
        interviews.style.display = 'none';  
        opp.style.display = 'block';  




});







