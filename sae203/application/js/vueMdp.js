const input = document.getElementById('mdp');
const mdpOk = document.getElementById('showPwd');

function activemdp (){
    if (input.type == "password"){
        input.type = "text";
    }
    else {
        input.type = "password";
    }
}

if (mdpOk != null) mdpOk.addEventListener('click', activemdp);

const input1 = document.getElementById('password');
const mdpOk1 = document.getElementById('showPwd1');

function activemdp1 (){
    if (input1.type == "password"){
        input1.type = "text";
    }
    else {
        input1.type = "password";
    }
}

if (mdpOk1 != null) mdpOk1.addEventListener('click', activemdp1);


const input2 = document.getElementById('password2');
const mdpOk2 = document.getElementById('showPwd2');

function activemdp2 (){
    if (input2.type == "password"){
        input2.type = "text";
    }
    else {
        input2.type = "password";
    }
}

if (mdpOk2 != null) mdpOk2.addEventListener('click', activemdp2);