function format(cmd,arg=null){
    document.execCommand(cmd,false,arg);
}

function insertTable(){
    let rows=prompt("Number of rows:");
    let cols=prompt("Number of columns:");
    if(rows && cols){
        let table="<table border='1' style='border-collapse:collapse;width:100%;'>";
        for(let i=0;i<rows;i++){
            table+="<tr>";
            for(let j=0;j<cols;j++){
                table+="<td>&nbsp;</td>";
            }
            table+="</tr>";
        }
        table+="</table><br>";
        document.getElementById("editor").innerHTML+=table;
    }
}

function insertImage(){
    let url=prompt("Enter image URL:");
    if(url) document.execCommand('insertImage', false, url);
}