#include <stdio.h>
#include <conio.h>
#include <math.h>

float f(float x) {
    return 1 / (1 + x * x);
}

int main() {
    int i, n;
    float a, b, h, x, sum, integral;

    printf("Enter lower limit: ");
    scanf("%f", &a);

    printf("Enter upper limit: ");
    scanf("%f", &b);

    printf("Enter number of sub-intervals: ");
    scanf("%d", &n);

    h = (b - a) / n;
    sum = f(a) + f(b);

    for (i = 1; i < n; i++) {
        x = a + i * h;
        sum = sum + 2 * f(x);
    }

    integral = (h / 2) * sum;

    printf("Value of integration = %f", integral);

    getch();
    return 0;
}

