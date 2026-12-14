import java.time.LocalDate;

public class Persona implements AutoCloseable {
    private String dni;
    private String nombre;
    private String apellidos;
    private LocalDate fechaNacimiento;
    private LocalDate fechaEmision;
    private LocalDate fechaValidez;

    public Persona(
            String dni,
            String nombre,
            String apellidos,
            LocalDate fechaNacimiento,
            LocalDate fechaEmision,
            LocalDate fechaValidez
    ) {
        this.dni = dni;
        this.nombre = nombre;
        this.apellidos = apellidos;
        this.fechaNacimiento = fechaNacimiento;
        this.fechaEmision = fechaEmision;
        this.fechaValidez = fechaValidez;
    }

    // Equivalente al destructor de PHP (Java no tiene destructores)
    @Override
    public void close() {
        System.out.println("Se destruye el objeto de " + nombre + " " + apellidos);
    }

    // Getters
    public String getDni() {
        return dni;
    }

    public String getNombre() {
        return nombre;
    }

    public String getApellidos() {
        return apellidos;
    }

    public LocalDate getFechaNacimiento() {
        return fechaNacimiento;
    }

    public LocalDate getFechaEmision() {
        return fechaEmision;
    }

    public LocalDate getFechaValidez() {
        return fechaValidez;
    }

    // Setters
    public void setDni(String dni) {
        this.dni = dni;
    }

    public void setNombre(String nombre) {
        this.nombre = nombre;
    }

    public void setApellidos(String apellidos) {
        this.apellidos = apellidos;
    }

    public void setFechaNacimiento(LocalDate fechaNacimiento) {
        this.fechaNacimiento = fechaNacimiento;
    }

    public void setFechaEmision(LocalDate fechaEmision) {
        this.fechaEmision = fechaEmision;
    }

    public void setFechaValidez(LocalDate fechaValidez) {
        this.fechaValidez = fechaValidez;
    }
}
