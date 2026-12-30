#include <stdio.h>
#include <conio.h>

int main() {
    int n, i;
    float x[20], y[20];
    float sx = 0, sy = 0, sxy = 0, sx2 = 0;
    float a, b;

    printf("Enter the number of data points: ");
    scanf("%d", &n);

    printf("Enter the values of x & y:\n");
    for(i = 0; i < n; i++) {
        scanf("%f %f", &x[i], &y[i]);
        sx = sx + x[i];
        sy = sy + y[i];
        sxy = sxy + x[i] * y[i];
        sx2 = sx2 + x[i] * x[i];
    }

    // Calculating slope (b) and intercept (a)
    b = (n * sxy - sx * sy) / (n * sx2 - sx * sx);
    a = (sy - b * sx) / n;

    // Printing the result
    printf("Fitted straight line is: y = %.4f + %.4fx\n", a, b);

    return 0;
}

