CREATE TABLE staff (
    id INT GENERATED ALWAYS AS IDENTITY (START WITH 1, INCREMENT BY 1) PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    CHECK (role IN ('ADMIN', 'DOCTOR', 'PHARMACIST'))
);

CREATE TABLE patients (
    id INT GENERATED ALWAYS AS IDENTITY (START WITH 1, INCREMENT BY 1) PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender VARCHAR(20) NOT NULL,
    phone VARCHAR(30),
    registered_by_doctor_id INT NOT NULL,
    CONSTRAINT fk_patients_doctor
        FOREIGN KEY (registered_by_doctor_id) REFERENCES staff(id)
);

CREATE TABLE medications (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    dosage_form VARCHAR(50) NOT NULL,
    concentration VARCHAR(50) NOT NULL
);

CREATE TABLE medication_batches (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    medication_id INT NOT NULL,
    batch_number VARCHAR(50) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    expiry_date DATE NOT NULL,

    CONSTRAINT fk_batch_medication
        FOREIGN KEY (medication_id)
        REFERENCES medications(id),

    CONSTRAINT uq_medication_batch
        UNIQUE (medication_id, batch_number),

    CONSTRAINT chk_stock
        CHECK (stock_quantity >= 0)
);


CREATE TABLE prescriptions (
    id INT GENERATED ALWAYS AS IDENTITY (START WITH 1, INCREMENT BY 1) PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'PENDING',
    CONSTRAINT fk_prescriptions_patient
        FOREIGN KEY (patient_id) REFERENCES patients(id),
    CONSTRAINT fk_prescriptions_doctor
        FOREIGN KEY (doctor_id) REFERENCES staff(id),
    CHECK (status IN ('PENDING', 'DISPENSED', 'CANCELLED'))
);

CREATE TABLE prescription_items(
    prescription_id INT NOT NULL,
    medication_id INT NOT NULL,
    quantity INT NOT NULL,
    dosage_instructions VARCHAR(255) NOT NULL,
    dispensed_by_pharmacist_id INT,
    dispensed_at TIMESTAMP,
    batch_id INT,
    FOREIGN KEY (batch_id) REFERENCES medication_batches(id),
    CONSTRAINT fk_items_prescription
        FOREIGN KEY (prescription_id)
        REFERENCES prescriptions(id),
    CONSTRAINT fk_prescriptions_medication
        FOREIGN KEY (medication_id) REFERENCES medications(id),
    CONSTRAINT fk_prescriptions_pharmacist
        FOREIGN KEY (dispensed_by_pharmacist_id) REFERENCES staff(id),
    PRIMARY KEY(prescription_id,medication_id)
);

CREATE TABLE operation_logs (
    id INT GENERATED ALWAYS AS IDENTITY (START WITH 1, INCREMENT BY 1) PRIMARY KEY,
    user_id INT NOT NULL,
    action_type VARCHAR(40) NOT NULL,
    quantity_change INT,
    details VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_operation_logs_user
        FOREIGN KEY (user_id) REFERENCES staff(id)
);

