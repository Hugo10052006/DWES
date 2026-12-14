import java.time.LocalDate;

public class Estudiante extends Persona {
    private String matricula;
    private String titulacion;
    private int curso;

    public Estudiante(
            String dni,
            String nombre,
            String apellidos,
            LocalDate fechaNacimiento,
            LocalDate fechaEmision,
            LocalDate fechaValidez,
            String matricula,
            String titulacion,
            int curso
    ) {
        super(dni, nombre, apellidos, fechaNacimiento, fechaEmision, fechaValidez);

        this.matricula = matricula;
        this.titulacion = titulacion;
        this.curso = curso;
    }

    // Equivalente al destructor de PHP
    @Override
    public void close() {
        System.out.println("Se destruye el estudiante con matrícula " + matricula);
        super.close();
    }

    // Getters
    public String getMatricula() {
        return matricula;
    }

    public String getTitulacion() {
        return titulacion;
    }

    public int getCurso() {
        return curso;
    }

    // Setters
    public void setMatricula(String matricula) {
        this.matricula = matricula;
    }

    public void setTitulacion(String titulacion) {
        this.titulacion = titulacion;
    }

    public void setCurso(int curso) {
        this.curso = curso;
    }
}
