<?php

namespace Database\Seeders;

use App\Models\AcademicEvent;
use App\Models\AttendanceRecord;
use App\Models\Book;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@academico.edu'],
            ['name' => 'Administrador', 'password' => Hash::make('admin1234')]
        );

        $teachersData = [
            ['code'=>'DOC-001','name'=>'Prof. Roberto Sánchez','email'=>'r.sanchez@academico.edu','phone'=>'0987-001','subject'=>'Matemáticas','specialty'=>'Álgebra y Cálculo',   'bio'=>'Licenciado en Matemáticas con 15 años de experiencia.',     'status'=>'active'],
            ['code'=>'DOC-002','name'=>'Prof. Elena Vargas',   'email'=>'e.vargas@academico.edu', 'phone'=>'0987-002','subject'=>'Física',      'specialty'=>'Física Cuántica',      'bio'=>'Magíster en Física Aplicada, investigadora activa.',         'status'=>'active'],
            ['code'=>'DOC-003','name'=>'Prof. Miguel Ortega',  'email'=>'m.ortega@academico.edu', 'phone'=>'0987-003','subject'=>'Química',     'specialty'=>'Química Orgánica',     'bio'=>'Doctor en Ciencias Químicas con publicaciones internacionales.','status'=>'active'],
            ['code'=>'DOC-004','name'=>'Prof. Laura Medina',   'email'=>'l.medina@academico.edu', 'phone'=>'0987-004','subject'=>'Historia',    'specialty'=>'Historia de América',  'bio'=>'Historiadora con especialización en América Latina.',         'status'=>'inactive'],
            ['code'=>'DOC-005','name'=>'Prof. Javier Rojas',   'email'=>'j.rojas@academico.edu',  'phone'=>'0987-005','subject'=>'Literatura',  'specialty'=>'Literatura Clásica',   'bio'=>'Escritor y docente, enfoque en literatura hispanoamericana.', 'status'=>'active'],
            ['code'=>'DOC-006','name'=>'Prof. Carmen Flores',  'email'=>'c.flores@academico.edu', 'phone'=>'0987-006','subject'=>'Biología',    'specialty'=>'Biología Celular',     'bio'=>'Bióloga con 10 años de experiencia en laboratorio.',          'status'=>'active'],
        ];

        $teachers = [];
        foreach ($teachersData as $td) {
            $teachers[] = Teacher::firstOrCreate(['code' => $td['code']], $td);
        }

        $coursesData = [
            ['code'=>'CUR-001','name'=>'Matemáticas Avanzadas','teacher_id'=>$teachers[0]->id,'grade'=>'11','section'=>'A','schedule'=>'Lun/Mié/Vie 08:00','classroom'=>'Aula 101','max_students'=>30,'status'=>'active'],
            ['code'=>'CUR-002','name'=>'Física Cuántica',       'teacher_id'=>$teachers[1]->id,'grade'=>'12','section'=>'A','schedule'=>'Mar/Jue 10:00',    'classroom'=>'Lab 02',  'max_students'=>25,'status'=>'active'],
            ['code'=>'CUR-003','name'=>'Química Orgánica',      'teacher_id'=>$teachers[2]->id,'grade'=>'11','section'=>'B','schedule'=>'Lun/Mié 14:00',    'classroom'=>'Lab 01',  'max_students'=>28,'status'=>'active'],
            ['code'=>'CUR-004','name'=>'Historia Universal',    'teacher_id'=>$teachers[3]->id,'grade'=>'10','section'=>'A','schedule'=>'Vie 08:00',         'classroom'=>'Aula 203','max_students'=>35,'status'=>'active'],
            ['code'=>'CUR-005','name'=>'Literatura Clásica',    'teacher_id'=>$teachers[4]->id,'grade'=>'10','section'=>'B','schedule'=>'Mar/Jue 12:00',    'classroom'=>'Aula 105','max_students'=>30,'status'=>'active'],
            ['code'=>'CUR-006','name'=>'Biología Celular',      'teacher_id'=>$teachers[5]->id,'grade'=>'12','section'=>'B','schedule'=>'Lun/Jue 09:00',    'classroom'=>'Lab 03',  'max_students'=>26,'status'=>'active'],
        ];

        $courses = [];
        foreach ($coursesData as $cd) {
            $courses[] = Course::firstOrCreate(['code' => $cd['code']], $cd);
        }

        $studentsData = [
            ['code'=>'EST-001','name'=>'Ana García López',      'email'=>'a.garcia@est.edu',    'phone'=>'0981-001','grade'=>'10','section'=>'A','career'=>'Ciencias',   'birth_date'=>'2008-03-15','address'=>'Av. Principal 123','guardian_name'=>'Carmen López',   'guardian_phone'=>'0991-001','status'=>'active'],
            ['code'=>'EST-002','name'=>'Carlos Mendoza Ruiz',   'email'=>'c.mendoza@est.edu',   'phone'=>'0981-002','grade'=>'10','section'=>'B','career'=>'Humanidades','birth_date'=>'2008-07-22','address'=>'Calle Sur 456',    'guardian_name'=>'Pedro Mendoza',  'guardian_phone'=>'0991-002','status'=>'active'],
            ['code'=>'EST-003','name'=>'María Torres Vega',     'email'=>'m.torres@est.edu',    'phone'=>'0981-003','grade'=>'11','section'=>'A','career'=>'Ciencias',   'birth_date'=>'2007-11-08','address'=>'Urb. Norte 789',   'guardian_name'=>'Rosa Vega',      'guardian_phone'=>'0991-003','status'=>'active'],
            ['code'=>'EST-004','name'=>'Luis Herrera Castro',   'email'=>'l.herrera@est.edu',   'phone'=>'0981-004','grade'=>'11','section'=>'B','career'=>'Tecnología', 'birth_date'=>'2007-05-30','address'=>'Jr. Este 321',     'guardian_name'=>'Juan Herrera',   'guardian_phone'=>'0991-004','status'=>'inactive'],
            ['code'=>'EST-005','name'=>'Sofía Ramírez Mora',    'email'=>'s.ramirez@est.edu',   'phone'=>'0981-005','grade'=>'12','section'=>'A','career'=>'Arte',       'birth_date'=>'2006-09-14','address'=>'Av. Oeste 654',    'guardian_name'=>'Lucía Mora',     'guardian_phone'=>'0991-005','status'=>'active'],
            ['code'=>'EST-006','name'=>'Diego Flores Jiménez',  'email'=>'d.flores@est.edu',    'phone'=>'0981-006','grade'=>'12','section'=>'B','career'=>'Ciencias',   'birth_date'=>'2006-02-28','address'=>'Pasaje Central 9', 'guardian_name'=>'Mario Flores',   'guardian_phone'=>'0991-006','status'=>'pending'],
            ['code'=>'EST-007','name'=>'Valentina Cruz Pérez',  'email'=>'v.cruz@est.edu',      'phone'=>'0981-007','grade'=>'10','section'=>'A','career'=>'Humanidades','birth_date'=>'2008-12-03','address'=>'Calle Norte 147',  'guardian_name'=>'Andrea Pérez',   'guardian_phone'=>'0991-007','status'=>'active'],
            ['code'=>'EST-008','name'=>'Andres Morales Lima',   'email'=>'a.morales@est.edu',   'phone'=>'0981-008','grade'=>'10','section'=>'B','career'=>'Tecnología', 'birth_date'=>'2008-06-19','address'=>'Urb. Sur 258',     'guardian_name'=>'Carmen Lima',    'guardian_phone'=>'0991-008','status'=>'inactive'],
            ['code'=>'EST-009','name'=>'Isabella Reyes Torres', 'email'=>'i.reyes@est.edu',     'phone'=>'0981-009','grade'=>'11','section'=>'A','career'=>'Ciencias',   'birth_date'=>'2007-04-07','address'=>'Av. Central 369',  'guardian_name'=>'Marcela Torres', 'guardian_phone'=>'0991-009','status'=>'active'],
            ['code'=>'EST-010','name'=>'Sebastián Castro Mora', 'email'=>'s.castro@est.edu',    'phone'=>'0981-010','grade'=>'11','section'=>'B','career'=>'Tecnología', 'birth_date'=>'2007-08-25','address'=>'Jr. Norte 741',    'guardian_name'=>'Felipe Castro',  'guardian_phone'=>'0991-010','status'=>'active'],
            ['code'=>'EST-011','name'=>'Camila Vargas Ríos',    'email'=>'c.vargas@est.edu',    'phone'=>'0981-011','grade'=>'12','section'=>'A','career'=>'Arte',       'birth_date'=>'2006-01-11','address'=>'Calle Este 852',   'guardian_name'=>'Patricia Ríos',  'guardian_phone'=>'0991-011','status'=>'active'],
            ['code'=>'EST-012','name'=>'Mateo Jiménez Salinas', 'email'=>'mat.jimenez@est.edu', 'phone'=>'0981-012','grade'=>'12','section'=>'B','career'=>'Ciencias',   'birth_date'=>'2006-10-17','address'=>'Urb. Oeste 963',   'guardian_name'=>'Jorge Jiménez',  'guardian_phone'=>'0991-012','status'=>'active'],
        ];

        $students = [];
        foreach ($studentsData as $sd) {
            $students[] = Student::firstOrCreate(['code' => $sd['code']], $sd);
        }

        // Enrollments
        $map = [0=>[2,3],1=>[4,5],2=>[2,3],3=>[0,1,6,7],4=>[1,7],5=>[10,11]];
        foreach ($map as $ci => $sis) {
            foreach ($sis as $si) {
                $students[$si]->courses()->syncWithoutDetaching([
                    $courses[$ci]->id => ['enrolled_at' => now()->toDateString()],
                ]);
            }
        }

        // Grades
        $gradeValues = [
            [7.5,8.0,8.5],[6.0,7.0,7.5],[9.0,9.5,9.8],[5.0,5.5,6.0],
            [9.2,9.0,9.5],[7.8,8.2,8.0],[9.5,9.8,10.0],[4.5,5.0,5.5],
            [8.8,9.0,9.2],[8.0,8.5,8.0],[9.1,9.3,9.0],[7.5,8.0,7.8],
        ];
        foreach ($students as $i => $student) {
            $vals = $gradeValues[$i];
            Grade::firstOrCreate(
                ['student_id'=>$student->id,'course_id'=>$courses[$i % 6]->id,'period'=>'2025-I'],
                ['grade1'=>$vals[0],'grade2'=>$vals[1],'grade3'=>$vals[2]]
            );
        }

        // Attendance (last 5 days)
        $aStatuses = ['present','present','present','absent','late','present','present','present','absent','present','present','present'];
        for ($d = 4; $d >= 0; $d--) {
            $date = now()->subDays($d)->toDateString();
            foreach ($students as $i => $student) {
                AttendanceRecord::firstOrCreate(
                    ['student_id'=>$student->id,'course_id'=>$courses[0]->id,'date'=>$date],
                    ['status'=>$aStatuses[$i % count($aStatuses)]]
                );
            }
        }

        // Books
        $booksData = [
            ['title'=>'Cálculo Diferencial',      'author'=>'James Stewart',    'category'=>'Matemáticas', 'isbn'=>'978-0-538-49867-8','copies'=>5,'available'=>4,'color'=>'#6366f1','status'=>'active'],
            ['title'=>'Física Universitaria',     'author'=>'Hugh D. Young',    'category'=>'Física',      'isbn'=>'978-0-321-90704-3','copies'=>4,'available'=>2,'color'=>'#06b6d4','status'=>'active'],
            ['title'=>'Química General',           'author'=>'Raymond Chang',    'category'=>'Química',     'isbn'=>'978-0-07-351119-5','copies'=>6,'available'=>5,'color'=>'#10b981','status'=>'active'],
            ['title'=>'Historia Universal',        'author'=>'Felipe Fernández', 'category'=>'Historia',    'isbn'=>null,               'copies'=>3,'available'=>3,'color'=>'#f59e0b','status'=>'active'],
            ['title'=>'El Quijote',                'author'=>'Miguel de Cervantes','category'=>'Literatura', 'isbn'=>'978-84-206-4298-8','copies'=>4,'available'=>1,'color'=>'#ec4899','status'=>'active'],
            ['title'=>'Programación en Python',    'author'=>'Mark Lutz',        'category'=>'Tecnología',  'isbn'=>'978-1-449-35573-9','copies'=>5,'available'=>5,'color'=>'#8b5cf6','status'=>'active'],
            ['title'=>'Biología Celular',          'author'=>'Harvey Lodish',    'category'=>'Biología',    'isbn'=>'978-1-4641-8339-3','copies'=>3,'available'=>2,'color'=>'#14b8a6','status'=>'active'],
            ['title'=>'Fundamentos de Economía',   'author'=>'N. Gregory Mankiw','category'=>'Economía',   'isbn'=>'978-1-305-58512-6','copies'=>4,'available'=>0,'color'=>'#f97316','status'=>'active'],
        ];
        foreach ($booksData as $bd) {
            Book::firstOrCreate(['title' => $bd['title'], 'author' => $bd['author']], $bd);
        }

        // Academic Events
        $eventsData = [
            ['title'=>'Exámenes Parciales',         'description'=>'Primer período 2025','event_date'=>now()->addDays(5)->toDateString(), 'time'=>'07:00','location'=>'Aulas generales','type'=>'academico',     'status'=>'confirmado', 'color'=>'#ef4444'],
            ['title'=>'Reunión de Docentes',         'description'=>'Sala de conferencias','event_date'=>now()->addDays(10)->toDateString(),'time'=>'15:00','location'=>'Sala A',         'type'=>'administrativo','status'=>'confirmado', 'color'=>'#6366f1'],
            ['title'=>'Día del Estudiante',          'description'=>'Actividades especiales','event_date'=>now()->addDays(15)->toDateString(),'time'=>null,  'location'=>'Patio central',  'type'=>'cultural',      'status'=>'planificado','color'=>'#ec4899'],
            ['title'=>'Entrega de Calificaciones',   'description'=>'Portal de notas abierto','event_date'=>now()->addDays(20)->toDateString(),'time'=>'08:00','location'=>'Secretaría',  'type'=>'academico',     'status'=>'confirmado', 'color'=>'#10b981'],
            ['title'=>'Torneo Deportivo Interclase', 'description'=>'Fútbol y básquetbol',  'event_date'=>now()->addDays(25)->toDateString(),'time'=>'09:00','location'=>'Cancha',        'type'=>'deportivo',     'status'=>'planificado','color'=>'#f59e0b'],
            ['title'=>'Clausura del Período',        'description'=>'Acto de cierre 2025',  'event_date'=>now()->addDays(30)->toDateString(),'time'=>'10:00','location'=>'Auditorio',     'type'=>'academico',     'status'=>'planificado','color'=>'#8b5cf6'],
        ];
        foreach ($eventsData as $ed) {
            AcademicEvent::firstOrCreate(['title' => $ed['title'], 'event_date' => $ed['event_date']], $ed);
        }

        // Payments
        $concepts = ['Matrícula 2025','Pensión Enero','Pensión Febrero','Pensión Marzo','Material Didáctico'];
        $pStatuses = ['paid','paid','paid','pending','paid','pending','paid','overdue','paid','paid','paid','pending'];
        foreach ($students as $i => $student) {
            foreach ($concepts as $j => $concept) {
                $status = ($j === 3 || $j === 5) ? ($pStatuses[$i] ?? 'pending') : 'paid';
                $paidDate = $status === 'paid' ? now()->subDays(rand(1,60))->toDateString() : null;
                Payment::firstOrCreate(
                    ['receipt_number'=>'REC-'.str_pad($i*10+$j+1,5,'0',STR_PAD_LEFT)],
                    [
                        'student_id'=>$student->id,
                        'concept'=>$concept,
                        'amount'=>$j===0?250.00:($j===4?45.00:150.00),
                        'due_date'=>now()->subMonths(4-$j)->toDateString(),
                        'paid_date'=>$paidDate,
                        'status'=>$status,
                    ]
                );
            }
        }
    }
}
