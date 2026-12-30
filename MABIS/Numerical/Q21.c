#include <stdio.h>
#include <conio.h>

// Function defining the differential equation dy/dx = f(x, y)
float f(float x, float y) {
    return x + y;
}

int main() {
    int i, n;
    float x, y, h, xn;
    float k1, k2, k3, k4;

    printf("Enter initial values of x & y: ");
    scanf("%f %f", &x, &y);

    printf("Enter the value of x to find y: ");
    scanf("%f", &xn);

    printf("Enter step size: ");
    scanf("%f", &h);

    // Calculate number of steps needed
    n = (int)((xn - x) / h);

    // Runge-Kutta 4th Order Iteration Loop
    for (i = 1; i <= n; i++) {
        k1 = f(x, y);
        k2 = f(x + h / 2.0, y + h * k1 / 2.0);
        k3 = f(x + h / 2.0, y + h * k2 / 2.0);
        k4 = f(x + h, y + h * k3);

        // Update y value using weighted average of increments
        y = y + (h / 6.0) * (k1 + 2 * k2 + 2 * k3 + k4);
        
        // Advance x to the next step
        x = x + h;
    }

    printf("\nValue of y at x = %.4f is %.4f\n", xn, y);

    getch();
    return 0;
}

