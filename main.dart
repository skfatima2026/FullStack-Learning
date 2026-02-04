void main(){
    // }); // list of studs

  // List<student> name = [
  //   student('TOMmy', 1, 45),
  //   student('Jerry',2,30),
  // ];
  // name.forEach((element) {
  //   print('Name: ${element.name} and maarks is : ${element.marks}');
  // }); 
  
  student stud = student ('Tom Holland',22,70);  // object creation with constructor 
  student stud2= student("Robert Dowrey",18,30);

  stud2.myDetails();

  stud.myDetails();
  // stud.updateMarks(33);

  // stud.name ="Tom Holland"; normal oobj creation w/o constructor
  // stud.rno=22;
  // stud.marks = 85;
  // stud.isstudentPass = true;
  // stud.myDetails();
  // stud.updateMarks(32);

  // student stud1 = student();
  // stud1.name ="robert Dowrey";
  // stud1.rno=18;
  // stud1.marks =33;
  // stud1.isstudentPass = false;
  // stud1.myDetails();
  // stud1.updateMarks(75);
}

class student {
  String name='';
  int rno = 0;
  int? marks;
  bool? isstudentPass;


student(this.name,this.rno,this.marks,[this.isstudentPass]){
  if(this.marks! < 33){
    this.isstudentPass = false;
  }
}
// In Dart, square brackets [] in a constructor parameter list mean that the parameter is optional and positional.

// So, in your constructor:
// student(this.name, this.rno, this.marks, [this.isstudentPass])

// The first three parameters (name, rno, marks) are required.
// The last parameter (isstudentPass) is optional. You can provide it, but you don’t have to.
// This allows you to create a student object with or without specifying isstudentPass. If you don’t provide it, its value will be null (or set by logic inside the constructor).

void myDetails(){
  print('Name:$name');
  print('rollno: $rno');
  print('marks: $marks');
  print('is Student is pass : $isstudentPass');
  print('------------------------------------');
}

void updateMarks(int newMarks){
  marks =  newMarks;
  if(marks! < 33){
    isstudentPass=true;
  }else{
    isstudentPass = false;
  }
  }
}
