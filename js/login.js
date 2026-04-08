document.addEventListener("DOMContentLoaded", function() {
    // Check if elements exist
    var logOne = document.getElementById("logone");
    var logTwo = document.getElementById("logtwo");
    var logThree = document.getElementById("logthree");

    // Ensure all elements are present before starting the interval
    if (logOne && logTwo && logThree) {
        var k = 0;
        setInterval(function(){ 
            if(k === 0) {
                logOne.style.display = "block";
                logTwo.style.display = "none";
                logThree.style.display = "none";
                k = 1;
            } else if(k === 1) {
                logOne.style.display = "none";
                logTwo.style.display = "block";
                logThree.style.display = "none";
                k = 2;
            } else {
                logOne.style.display = "none";
                logTwo.style.display = "none";
                logThree.style.display = "block";
                k = 0;
            }
        }, 5000);
    } else {
        console.log("One or more elements (#logone, #logtwo, #logthree) not found in the DOM.");
    }
});
