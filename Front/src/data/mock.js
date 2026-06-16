export const students = [
  { id: 1, name: 'Ana García López',      code: 'EST-001', grade: '10°A', gpa: 9.2, attendance: 95, status: 'active',   avatar: 'AG', career: 'Ciencias' },
  { id: 2, name: 'Carlos Mendoza Ruiz',   code: 'EST-002', grade: '10°B', gpa: 8.5, attendance: 88, status: 'active',   avatar: 'CM', career: 'Humanidades' },
  { id: 3, name: 'María Torres Vega',     code: 'EST-003', grade: '11°A', gpa: 9.7, attendance: 98, status: 'active',   avatar: 'MT', career: 'Ciencias' },
  { id: 4, name: 'Luis Herrera Castro',   code: 'EST-004', grade: '11°B', gpa: 7.1, attendance: 72, status: 'inactive', avatar: 'LH', career: 'Tecnología' },
  { id: 5, name: 'Sofía Ramírez Mora',    code: 'EST-005', grade: '12°A', gpa: 9.0, attendance: 91, status: 'active',   avatar: 'SR', career: 'Arte' },
  { id: 6, name: 'Diego Flores Jiménez', code: 'EST-006', grade: '12°B', gpa: 8.8, attendance: 85, status: 'pending',  avatar: 'DF', career: 'Ciencias' },
  { id: 7, name: 'Valentina Cruz Pérez', code: 'EST-007', grade: '10°A', gpa: 9.4, attendance: 97, status: 'active',   avatar: 'VC', career: 'Humanidades' },
  { id: 8, name: 'Andres Morales Lima',  code: 'EST-008', grade: '10°B', gpa: 6.8, attendance: 65, status: 'inactive', avatar: 'AM', career: 'Tecnología' },
]

export const teachers = [
  { id: 1, name: 'Prof. Roberto Sánchez', subject: 'Matemáticas',  courses: 3, students: 78, status: 'active',   avatar: 'RS' },
  { id: 2, name: 'Prof. Elena Vargas',    subject: 'Física',        courses: 2, students: 54, status: 'active',   avatar: 'EV' },
  { id: 3, name: 'Prof. Miguel Ortega',   subject: 'Química',       courses: 3, students: 65, status: 'active',   avatar: 'MO' },
  { id: 4, name: 'Prof. Laura Medina',    subject: 'Historia',      courses: 2, students: 48, status: 'inactive', avatar: 'LM' },
  { id: 5, name: 'Prof. Javier Rojas',    subject: 'Literatura',    courses: 4, students: 90, status: 'active',   avatar: 'JR' },
]

export const courses = [
  { id: 1, name: 'Matemáticas Avanzadas', teacher: 'Prof. Roberto Sánchez', students: 28, grade: '11°A', schedule: 'Lun/Mié/Vie 08:00' },
  { id: 2, name: 'Física Cuántica',       teacher: 'Prof. Elena Vargas',    students: 22, grade: '12°A', schedule: 'Mar/Jue 10:00' },
  { id: 3, name: 'Química Orgánica',      teacher: 'Prof. Miguel Ortega',   students: 25, grade: '11°B', schedule: 'Lun/Mié 14:00' },
  { id: 4, name: 'Historia Universal',    teacher: 'Prof. Laura Medina',    students: 30, grade: '10°A', schedule: 'Vie 08:00' },
  { id: 5, name: 'Literatura Clásica',    teacher: 'Prof. Javier Rojas',    students: 24, grade: '10°B', schedule: 'Mar/Jue 12:00' },
]

export const dashboardStats = {
  totalStudents : 1248,
  totalTeachers :   87,
  totalCourses  :   34,
  avgGpa        :  8.6,
  studentsTrend : '+12%',
  teachersTrend :  '+3%',
  coursesTrend  :  '+5%',
  gpaTrend      : '+0.4',
}

export const monthlyEnrollment = [
  { month: 'Ene', count: 95 },
  { month: 'Feb', count: 108 },
  { month: 'Mar', count: 120 },
  { month: 'Abr', count: 112 },
  { month: 'May', count: 135 },
  { month: 'Jun', count: 128 },
  { month: 'Jul', count: 98 },
  { month: 'Ago', count: 145 },
  { month: 'Sep', count: 155 },
  { month: 'Oct', count: 142 },
  { month: 'Nov', count: 160 },
  { month: 'Dic', count: 118 },
]

export const gradeDistribution = [
  { label: 'Excelente (9-10)', value: 35, color: '#10b981' },
  { label: 'Bueno (7-8.9)',    value: 42, color: '#6366f1' },
  { label: 'Regular (5-6.9)', value: 18, color: '#f59e0b' },
  { label: 'Bajo (<5)',        value:  5, color: '#ef4444' },
]

export const recentActivity = [
  { id: 1, text: 'Ana García obtuvo 10 en Matemáticas',   time: 'Hace 5 min',   icon: 'grade',         color: '#10b981' },
  { id: 2, text: 'Nuevo estudiante registrado: Luis H.', time: 'Hace 12 min',  icon: 'person_add',    color: '#6366f1' },
  { id: 3, text: 'Asistencia registrada — Grupo 10°A',   time: 'Hace 30 min',  icon: 'fact_check',    color: '#06b6d4' },
  { id: 4, text: 'Prof. Vargas subió calificaciones',    time: 'Hace 1 hora',  icon: 'upload_file',   color: '#f59e0b' },
  { id: 5, text: 'Pago recibido — EST-004',              time: 'Hace 2 horas', icon: 'payments',      color: '#ec4899' },
]
