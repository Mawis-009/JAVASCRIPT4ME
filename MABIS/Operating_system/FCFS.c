// FCFS CPU Scheduling

#include <stdio.h>

typedef struct {
    int pid;
    int burst;
} process;

void calculateTime(process p[], int n, int waiting[], int turnaround[]) {
    int i;

    waiting[0] = 0;

    for (i = 1; i < n; i++)
        waiting[i] = waiting[i - 1] + p[i - 1].burst;

    for (i = 0; i < n; i++)
        turnaround[i] = waiting[i] + p[i].burst;
}

void calculateAverage(process p[], int n) {
    int i;
    int waiting[n], turnaround[n];
    int totalWaiting = 0, totalTurnaround = 0;

    calculateTime(p, n, waiting, turnaround);

    printf("\nProcess\tBurst Time\tWaiting Time\tTurnaround Time\n");

    for (i = 0; i < n; i++) {
        totalWaiting += waiting[i];
        totalTurnaround += turnaround[i];

        printf("P%d\t%d\t\t%d\t\t%d\n",
               p[i].pid, p[i].burst,
               waiting[i], turnaround[i]);
    }

    printf("\nAverage Waiting Time: %.2f",
           (double)totalWaiting / n);

    printf("\nAverage Turnaround Time: %.2f\n",
           (double)totalTurnaround / n);
}

int main() {
    int i, n;

    printf("Enter number of processes: ");
    scanf("%d", &n);

    process p[n];

    printf("\nEnter burst time:\n");

    for (i = 0; i < n; i++) {
        p[i].pid = i + 1;

        printf("P%d: ", i + 1);
        scanf("%d", &p[i].burst);
    }

    calculateAverage(p, n);

    return 0;
}
