const today = new Date();

let currentmonth = today.getMonth();

let currentyear = today.getFullYear();

const currentday = today.getDate();

function getmonthdates(months, years)
{
    return new Date(years, months + 1, 0).getDate();
}

function calendar ( month, year, day) 
{

    let i;

    let classname = '';

    let currentdayid = '';

    let days = "";

    const weekdays = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday","Sunday"];

    const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];

    const firstday = new Date(year, month, 1);

    const dayindex = firstday.getDay();

    const adjustedDayIndex = (dayindex === 0) ? 6 : dayindex - 1;

    let startday = adjustedDayIndex;

    let raw = adjustedDayIndex;

    const currentdayindex = ( today.getDay() === 0) ? 6 : today.getDay() - 1;

    const monthname = months[month];

    let monthdates = getmonthdates(month, year);

    document.getElementById("currentdate").innerHTML = day + " " + weekdays[currentdayindex] + " " + monthname + " " + year;

    for(i = 0; i < 7; i++)
    {
       
        if(i == 0)
            {
                days += "<tr>";
            }
        
            days += "<th class = weekdays>" + weekdays[i] + "</th>";
        
            if(i == 6 )
            {
                days += "</tr>";
        
            }
        
    }

    days += "<tr>"

    for( i = 0; i < startday; i++ )
    {
        days += "<td></td>";
    }

    for( i = 1; i <= monthdates; i++ )
    {
        if( raw === 6)
        {
            classname = 'sunday';
        }
        else
        {
            classname = '';
        }

    if( i == day )
    {
        currentdayid  = "currentday";
    }
    else
    {
        currentdayid  = '';
    }

    days += `<td class="${classname} days" id="${currentdayid}">${i}</td>`;
    
    if( raw === 6)
    {
        
        days += "</tr><tr>"
        raw = 0;
    }
    else
    {
         raw++;
    }

    }

    days += "</tr>";

    document.getElementById("table").innerHTML += days;
}

calendar ( currentmonth, currentyear, currentday );

document.getElementById("back").addEventListener("click", function()
{
    document.getElementById("table").innerHTML = "";
    
    currentmonth--;

    if(currentmonth < 0 )
    {
        currentmonth = 11;
        currentyear--;
    }
   

    calendar (  currentmonth, currentyear, currentday );
    
});

document.getElementById("forward").addEventListener("click", function()
{
    document.getElementById("table").innerHTML = "";

    currentmonth++;

    if(currentmonth > 11 )
    {
        currentmonth = 0;
        currentyear++;
    }
   

    calendar (  currentmonth, currentyear, currentday );
    
});

