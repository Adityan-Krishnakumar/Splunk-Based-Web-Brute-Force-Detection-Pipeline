#  Splunk-Based Web Brute-Force Detection Pipeline

This project demonstrates the complete deployment of a vulnerable web application target and the creation of a robust log collection and analysis pipeline using the Splunk ecosystem to detect automated brute-force attacks.

## Key Achievements

1.  **Full-Stack Deployment:** Successfully installed and configured the LAMP stack (Linux, Apache, MySQL, PHP) and WordPress on a dedicated Ubuntu Virtual Machine (VM).
2.  **Stable Log Ingestion:** Configured the Splunk Universal Forwarder to ensure reliable, high-volume forwarding of security logs (Apache Access, Apache Error, and Linux Auth logs) to a remote Splunk Enterprise server.
3.  **Security Analysis:** Developed specific Search Processing Language (SPL) queries to isolate and alert on attack patterns.

---

## System Architecture

The architecture illustrates the flow of data from the web application's log files into the security monitoring tool.

![Project Architecture Diagram](splunk/security_pipeline.png)

### Core Components
| Component | Function | Status |
| :--- | :--- | :--- |
| **Ubuntu VM** | Target host for the WordPress application and the Universal Forwarder. | Deployed (Static IP configured) |
| **Apache Access Log** | Primary log source for brute-force analysis. | Monitored by Splunk UF |
| **Splunk UF** | Collects and forwards logs via TCP Port 9997. | Fully Configured (`inputs.conf`, `outputs.conf`) |
| **Splunk Enterprise** | Receives, indexes (`web_logs`), and analyzes data. | Ready for Security Analysis |

---

## Detection Logic (SPL Queries)

The primary detection is based on identifying a high frequency of failed login requests (`POST /wordpress/wp-login.php`) originating from a single IP address.

### Web Brute-Force Detection Query

```splunk
index="web_logs" sourcetype="access_combined" 
| search POST /wordpress/wp-login.php 
| stats count as failed_attempts by clientip 
| where failed_attempts > 10 
| sort - failed_attempts