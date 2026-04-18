document.querySelectorAll("form").forEach(form=>{
form.addEventListener("submit",function(e){

let valid=true;

form.querySelectorAll("[required]").forEach(i=>{
if(i.value.trim()===""){
valid=false;
i.style.border="2px solid red";
}
});

if(!valid){
e.preventDefault();
alert("Fill all fields");
}

});
});