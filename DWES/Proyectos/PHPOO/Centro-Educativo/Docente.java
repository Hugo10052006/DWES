import java.time.LocalDate;

public class Docente extends Persona {
    private String numEmpleado;
    private String departamento;
    private LocalDate fechaIncorporacion;
    private double salarioBase;

    public Docente(
            String dni,
            String nombre,
            String apellidos,
            LocalDate fechaNacimiento,
            LocalDate fechaEmision,
            LocalDate fechaValidez,
            String numEmpleado,
            String departamento,
            LocalDate fechaIncorporacion,
            double salarioBase
    ) {
        super(dni, nombre, apellidos, fechaNacimiento, fechaEmision, fechaValidez);

        this.numEmpleado = numEmpleado;
        this.departamento = departamento;
        this.fechaIncorporacion = fechaIncorporacion;
        this.salarioBase = salarioBase;
    }

    // Equivalente al destructor de PHP
    @Override
    public void close() {
        System.out.println("Se destruye el docente con nº de empleado " + numEmpleado);
        super.close();
    }

    // Getters
    public String getNumEmpleado() {
        return numEmpleado;
    }

    public String getDepartamento() {
        return departamento;
    }

    public LocalDate getFechaIncorporacion() {
        return fechaIncorporacion;
    }

    public double getSalarioBase() {
        return salarioBase;
    }

    // Setters
    public void setNumEmpleado(String numEmpleado) {
        this.numEmpleado = numEmpleado;
    }

    public void setDepartamento(String departamento) {
        this.departamento = departamento;
    }

    public void setFechaIncorporacion(LocalDate fechaIncorporacion) {
        this.fechaIncorporacion = fechaIncorporacion;
    }

    public void setSalarioBase(double salarioBase) {
        this.salarioBase = salarioBase;
    }
}
