#include <stdio.h>
#include <conio.h>

int main() {
    int n, i, j;
    float x[20], y[20], xp, yp = 0, p;

    printf("Enter the number of data points: ");
    scanf("%d", &n);

    printf("Enter the values of x and y:\n");
    for (i = 0; i < n; i++) {
        scanf("%f %f", &x[i], &y[i]);
    }

    printf("Enter the value of x: ");
    scanf("%f", &xp);

    // Lagrange Interpolation Logic
    for (i = 0; i < n; i++) {
        p = 1; // Corrected from p = 1 (written as p=1 or p=2 in handwritten code)
        for (j = 0; j < n; j++) {
            if (i != j) {
                p = p * (xp - x[j]) / (x[i] - x[j]);
            }
        }
        yp = yp + p * y[i]; // Corrected from 'yp * p' to '+ p * y[i]'
    }

    printf("Interpolated value of y = %.4f\n", yp);
    return 0;
}

