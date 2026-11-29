
<div align="center">


### SAFEMINES: AIOT-BASED MINE GASES & ENVIRONMENTAL MONITORING 
SYSTEM FOR PROACTIVE UNDERGROUND COAL MINE SAFETY 

<p>
  <img src="https://img.shields.io/badge/Python-3776AB?style=for-the-badge&logo=python&logoColor=white">
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white">
  <img src="https://img.shields.io/badge/FastAPI-009688?style=for-the-badge&logo=fastapi&logoColor=white">
  <img src="https://img.shields.io/badge/TensorFlow-FF6F00?style=for-the-badge&logo=tensorflow&logoColor=white">
  <img src="https://img.shields.io/badge/Arduino-00979D?style=for-the-badge&logo=arduino&logoColor=white">
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white">
</p>

</div>

---

## Project Overview

**SafeMine** is a Final Year Project designed to support mining safety through the integration of Internet of Things (IoT), Machine Learning, and web-based monitoring technologies.

The system collects environmental data through hardware sensing components, processes the collected information using trained machine learning models, and presents monitoring and prediction results through a centralized web dashboard.

SafeMine aims to identify unusual environmental patterns and provide predictive insights that can support safer mining operations.

## Key Features

<table>
<tr>
<td width="50%">

### Sensor-Based Monitoring

Collects environmental readings through the hardware sensing unit.

</td>
<td width="50%">

### Hardware Communication

Uses transmitter and receiver modules to transfer sensor data.

</td>
</tr>
<tr>
<td width="50%">

### Machine Learning Integration

Integrates trained models for environmental data analysis.

</td>
<td width="50%">

### Anomaly Detection

Uses Isolation Forest to identify unusual data patterns.

</td>
</tr>
<tr>
<td width="50%">

### Future Risk Prediction

Uses an LSTM model to generate predictions from processed sensor features.

</td>
<td width="50%">

### Web-Based Dashboard

Provides a centralized interface for monitoring and accessing system information.

</td>
</tr>
</table>

## System Architecture

SafeMine consists of three main layers:

1. **Hardware Layer:** Collects environmental readings and transmits data using the hardware communication modules.
2. **Machine Learning Layer:** Processes sensor data, performs anomaly detection, and generates LSTM predictions.
3. **Application Layer:** Provides a web-based dashboard and communicates with the machine learning API.

<p align="center">
  <img src="Sreenshots/System_Design.PNG" alt="SafeMine System Architecture" width="850">
</p>

## Technologies Used

| Category | Technologies |
|---|---|
| Programming Languages | Python, PHP, C++ |
| Web Framework | Laravel |
| Machine Learning API | FastAPI |
| Machine Learning | TensorFlow, Keras, Scikit-learn |
| Data Processing | NumPy, Joblib |
| Frontend | HTML, CSS, JavaScript, Blade |
| Database | MySQL |
| Hardware Programming | Arduino |
| Model Formats | Pickle, Keras |

## Machine Learning Implementation

The project integrates trained machine learning models and preprocessing components for data analysis.

| Model / Component | Purpose |
|---|---|
| Isolation Forest | Detects anomalous patterns |
| LSTM | Generates future predictions |
| Imputer | Handles missing feature values |
| Scaler | Normalizes input features |

### Prediction Workflow

1. Receive sensor features through the API.
2. Convert incoming data into a numerical array.
3. Handle missing values using the trained imputer.
4. Scale the processed features.
5. Perform anomaly detection using Isolation Forest.
6. Generate an LSTM prediction.
7. Return the prediction results through the API.

## Hardware Implementation

The hardware component is responsible for sensor data communication.

The repository includes the following Arduino programs:

- `main_transmitter.py.ino`
- `middle_reciver_code.py.ino`

These programs implement the transmitter and receiver functionality used in the hardware communication setup.

## Dashboard Screenshots

The following section presents the user interface and major application screens.

### Main Dashboard

<p align="center">
  <img src="Sreenshots/Main_Dashboard(1).PNG" alt="SafeMine Login Interface" width="850">
</p>
<p align="center">
  <img src="Sreenshots/Main_Dashboard(2).PNG" alt="SafeMine Login Interface" width="850">
</p>
### Gas Monitoring Page

<p align="center">
  <img src="Sreenshots/Gas_Monitoring_Page.PNG" alt="SafeMine Main Dashboard" width="850">
</p>

### Predictive Insights 

<p align="center">
  <img src="Sreenshots/Predictive_Insights_inside_mine.PNG" alt="SafeMine Monitoring Interface" width="850">
</p>

### Device Info

<p align="center">
  <img src="Sreenshots/Device_Info.PNG" alt="SafeMine Prediction Results" width="850">
</p>
### Alert Page

<p align="center">
  <img src="Sreenshots/Alerts_info.PNG" alt="SafeMine Prediction Results" width="850">
</p>

## Project Structure

```text
SafeMine/
│
├── ai-api/
│   └── AI-API Folder/
│       ├── app.py
│       ├── trained model files
│       └── supporting scripts
│
├── Hardware Files/
│   ├── main_transmitter.py/
│   │   └── main_transmitter.py.ino
│   │
│   └── middle_reciver_code.py/
│       └── middle_reciver_code.py.ino
│
├── img/
│
├── mining-dashboard/
│   └── Laravel Dashboard/
│       ├── app/
│       ├── bootstrap/
│       ├── config/
│       ├── database/
│       ├── public/
│       ├── resources/
│       ├── routes/
│       ├── storage/
│       │   └── models/
│       ├── tests/
│       ├── app.py
│       ├── artisan
│       ├── composer.json
│       ├── requirements.txt
│       └── package.json
│
└── README.md
```

## Installation and Setup

### Prerequisites

Ensure that the following tools are installed:

- PHP
- Composer
- Python
- Node.js and npm
- MySQL
- Git

### 1. Clone the Repository

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
cd SafeMine
```

### 2. Configure the Laravel Dashboard

```bash
cd "mining-dashboard/Laravel Dashboard"

composer install

cp .env.example .env

php artisan key:generate
```

Configure your database credentials in the `.env` file.

Run database migrations if required:

```bash
php artisan migrate
```

Install frontend dependencies:

```bash
npm install
npm run build
```

Start the Laravel development server:

```bash
php artisan serve --port=8000
```

### 3. Configure the Machine Learning API

Open another terminal:

```bash
cd "mining-dashboard/Laravel Dashboard"
```

Create a Python virtual environment:

```bash
python -m venv venv
```

Activate it on Windows:

```powershell
.\venv\Scripts\Activate.ps1
```

Install the required dependencies:

```bash
pip install -r requirements.txt
```

Start the FastAPI service:

```bash
python -m uvicorn app:app --reload --host 127.0.0.1 --port 8001
```

### 4. Access the Application

| Component | URL |
|---|---|
| Laravel Dashboard | http://127.0.0.1:8000 |
| FastAPI Health Check | http://127.0.0.1:8001/api/health |
| FastAPI Documentation | http://127.0.0.1:8001/docs |

**Note:** Ensure that the Laravel application is configured to communicate with the FastAPI service on the correct host and port.

## API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/health` | Checks API availability |
| POST | `/api/predict` | Processes sensor features and returns prediction results |

## Future Enhancements

- Improve predictive model performance through further training and evaluation.
- Extend environmental monitoring capabilities.
- Enhance real-time alerts and notifications.
- Improve dashboard analytics and visualization.

## Project Contributors

**SafeMine – Final Year Project**

- **Project Type:** Team Project
- **Developer Contribution:** Hardware implementation, machine learning integration, and dashboard development.

<!-- Add contributor names and GitHub profile links here -->

---

<div align="center">

### SafeMine

**Supporting Safer Mining Through Technology**

</div>
