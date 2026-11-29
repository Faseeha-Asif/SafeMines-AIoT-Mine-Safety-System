
<div align="center">

# ⛏️ SafeMine

### Smart Mining Safety Monitoring System

**An IoT and Machine Learning Based Approach to Mining Safety**

<p>
  <img src="img/module_table_top.png" alt="SafeMine Project" width="750">
</p>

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

## 📌 Project Overview

**SafeMine** is a Final Year Project designed to support mining safety through the integration of Internet of Things (IoT), Machine Learning, and web-based monitoring technologies.

The system collects environmental data through hardware sensing components, processes the collected information using trained machine learning models, and presents monitoring and prediction results through a centralized web dashboard.

SafeMine aims to help identify unusual environmental patterns and provide predictive insights that can support safer mining operations.

## ✨ Key Features

<table>
<tr>
<td width="50%">

### 🌡️ Sensor-Based Monitoring
Collects environmental readings through the hardware sensing unit.

</td>
<td width="50%">

### 📡 Hardware Communication
Uses transmitter and receiver modules to transfer sensor data.

</td>
</tr>
<tr>
<td width="50%">

### 🤖 Machine Learning
Integrates trained models for environmental data analysis.

</td>
<td width="50%">

### 🚨 Anomaly Detection
Uses Isolation Forest to identify unusual data patterns.

</td>
</tr>
<tr>
<td width="50%">

### 🔮 Future Risk Prediction
Uses an LSTM model to generate predictions from processed sensor features.

</td>
<td width="50%">

### 📊 Web Dashboard
Provides a centralized interface for monitoring and accessing system information.

</td>
</tr>
</table>

## 🏗️ System Architecture

SafeMine consists of three main layers:

1. **Hardware Layer:** Collects environmental readings and transmits data using the hardware communication modules.
2. **Machine Learning Layer:** Processes sensor data, performs anomaly detection, and generates LSTM predictions.
3. **Application Layer:** Provides a web-based dashboard and communicates with the machine learning API.

<!-- Add your system architecture diagram here -->
<p align="center">
  <img src="img/system_architecture.png" alt="SafeMine System Architecture" width="850">
</p>

## 🛠️ Technologies Used

| Category | Technologies |
|---|---|
| Programming Languages | Python, PHP, C++ |
| Web Framework | Laravel |
| Machine Learning API | FastAPI |
| Machine Learning | TensorFlow, Keras, Scikit-learn |
| Data Processing | NumPy, Joblib |
| Frontend | HTML, CSS, JavaScript, Blade |
| Database | MySQL |
| Hardware | Arduino |
| Model Formats | `.pkl`, `.keras` |

## 🤖 Machine Learning Implementation

The project integrates machine learning models and preprocessing components for data analysis.

| Component | Purpose |
|---|---|
| Isolation Forest | Detects anomalous patterns |
| LSTM | Generates future predictions |
| Imputer | Handles missing feature values |
| Scaler | Normalizes input features |

### Prediction Workflow

- Receive sensor features through the API.
- Convert incoming data into a numerical array.
- Handle missing values using the trained imputer.
- Scale the processed features.
- Perform anomaly detection using Isolation Forest.
- Generate an LSTM prediction.
- Return the prediction results through the API.

## 🔌 Hardware Implementation

The hardware component is responsible for sensor data communication.

The repository includes the following Arduino programs:

- `main_transmitter.py.ino`
- `middle_reciver_code.py.ino`

These programs implement the transmitter and receiver functionality used in the hardware communication setup.

## 🖥️ Dashboard Preview

<!-- Replace these filenames with your actual screenshot filenames -->

### Login Interface

<p align="center">
  <img src="screenshots/login.png" alt="SafeMine Login Interface" width="850">
</p>

### Main Dashboard

<p align="center">
  <img src="screenshots/dashboard.png" alt="SafeMine Main Dashboard" width="850">
</p>

### Monitoring Interface

<p align="center">
  <img src="screenshots/monitoring.png" alt="SafeMine Monitoring Interface" width="850">
</p>

### Prediction Results

<p align="center">
  <img src="screenshots/prediction.png" alt="SafeMine Prediction Results" width="850">
</p>

## 📁 Project Structure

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

## ⚙️ Installation and Setup

### Prerequisites

Make sure the following tools are installed:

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

### 2. Configure Laravel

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

## 🔗 API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/health` | Checks API availability |
| POST | `/api/predict` | Processes sensor features and returns prediction results |

## 🚀 Future Enhancements

- Improve predictive model performance through further training and evaluation.
- Extend environmental monitoring capabilities.
- Enhance real-time alerts and notifications.
- Improve dashboard analytics and visualization.

## 👩‍💻 Project Contributors

**SafeMine – Final Year Project**

- **Project Type:** Team Project
- **Developer Contribution:** Hardware implementation, machine learning integration, and dashboard development.

<!-- Add contributor names and GitHub profiles here -->

---

<div align="center">

### ⛏️ SafeMine

**Technology for Smarter and Safer Mining**

</div>
