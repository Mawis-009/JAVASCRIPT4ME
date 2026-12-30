// Round Robin CPU Scheduling

#include <stdio.h>

typedef struct {
    int pid;
    int burst;
} process;

void waitingTime(process p[], int n, int waiting[], int quantum) {
    int i;
    int rem_bt[n];
    int t = 0;
    int flag;

    for (i = 0; i < n; i++)
        rem_bt[i] = p[i].burst;

    while (1) {
        flag = 1;

        for (i = 0; i < n; i++) {
            if (rem_bt[i] > 0) {
                flag = 0;

                if (rem_bt[i] > quantum) {
                    t += quantum;
                    rem_bt[i] -= quantum;
                }
                else {
                    t += rem_bt[i];

                    waiting[i] = t - p[i].burst;

                    rem_bt[i] = 0;
                }
            }
        }

        if (flag == 1)
            break;
    }
}

void turnaroundTime(process p[], int n,
                    int waiting[], int turnaround[]) {
    int i;

    for (i = 0; i < n; i++)
        turnaround[i] = p[i].burst + waiting[i];
}

void calculateTime(process p[], int n, int quantum) {
    int i;
    int waiting[n], turnaround[n];
    int totalWaiting = 0;
    int totalTurnaround = 0;

    waitingTime(p, n, waiting, quantum);
    turnaroundTime(p, n, waiting, turnaround);

    printf("\nProcess\tBurst Time\tWaiting Time\tTurnaround Time\n");

    for (i = 0; i < n; i++) {
        totalWaiting += waiting[i];
        totalTurnaround += turnaround[i];

        printf("P%d\t%d\t\t%d\t\t%d\n",
               p[i].pid,
               p[i].burst,
               waiting[i],
               turnaround[i]);
    }

    printf("\nAverage Waiting Time: %.2f",
           (double)totalWaiting / n);

    printf("\nAverage Turnaround Time: %.2f\n",
           (double)totalTurnaround / n);
}

int main() {
    int i, n, quantum;

    printf("Enter number of processes: ");
    scanf("%d", &n);

    process p[n];

    printf("\nEnter burst time:\n");

    for (i = 0; i < n; i++) {
        p[i].pid = i + 1;

        printf("P%d: ", i + 1);
        scanf("%d", &p[i].burst);
    }

    printf("\nEnter time quantum: ");
    scanf("%d", &quantum);

    calculateTime(p, n, quantum);

    return 0;
}
