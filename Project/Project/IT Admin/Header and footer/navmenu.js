document.getElementById("menuicon").addEventListener("click", function()
{
    var hnbar = document.getElementById("navmenu");

    hnbar.classList.toggle("openandclose");

});

document.getElementById("cancelicon").addEventListener("click", function()
{
    var hnbar = document.getElementById("navmenu");

    hnbar.classList.toggle("openandclose");
});


var navmenulinks = document.querySelectorAll('.navmenu li a');
var currentpagelink = document.querySelector('.navmenu li a.active');

navmenulinks.forEach(function(link) {

    link.addEventListener( "mouseover", function()
    {
        if(currentpagelink)
        {
            currentpagelink.classList.remove("active");
        }
    });

    link.addEventListener( "mouseout", function()
    {
        if(currentpagelink)
        {
            currentpagelink.classList.add("active");
        }
    });

});

window.addEventListener( "scroll", function()
{
    var nbar = document.querySelector("#navbar");
    
    var rect = nbar.getBoundingClientRect();

    var topposition = rect.top;

    var scrollhnbar = document.getElementById("navmenu");

    console.log("navbar:", topposition);

    scrollhnbar.style.top = topposition + (-16) + "px";

    
});

window.addEventListener( "scroll", function()
{
    var nbar = document.querySelector("#navmenu");
    
    var rect = nbar.getBoundingClientRect();

    var topposition = rect.top;

    console.log("navmenu:", topposition);

})


